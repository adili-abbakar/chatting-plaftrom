<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\GroupChat;
use App\Models\Message;
use App\Models\PrivateChat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

use function PHPUnit\Framework\returnSelf;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $privateChats = $user->chats()->where('isPrivate', true)->get();
        $groupChats   = $user->chats()->where('isPrivate', false)->get();

        return view('chat.index', [
            'user'         => $user,
            'privateChats' => $privateChats,
            'groupChats'   => $groupChats,
            'chat'         => null,             // no chat selected
            'messages'     => collect(),        // empty collection
            'commonGroups' => collect()
        ]);
    }


    public function show(Request $request, Chat $chat)
    {
        $user = $request->user();
        $privateChats = $user->chats()->where('isPrivate', true)->withMax('messages', 'created_at')->orderBy('messages_max_created_at', 'DESC')->get();
        $groupChats   = $user->chats()->where('isPrivate', false)->withMax('messages', 'created_at')->orderBy('messages_max_created_at', 'DESC')->get();

        // Always reload users for the chat
        $chat->load('users', 'messages.user');
        $commonGroups = [];

        if ($chat->isPrivate) {
            $chatPatner = $chat->users->where('id', '!=', $user->id)->first();
            $commonGroups = Chat::where('isPrivate', false)->whereHas('users', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->whereHas('users', function ($q) use ($chatPatner) {
                $q->where('user_id', $chatPatner->id);
            })->get();
        }

        $messages = $chat->messages()->latest()->get();

        return view('chat.index', [
            'user'         => $user,
            'privateChats' => $privateChats,
            'groupChats'   => $groupChats,
            'chat'         => $chat,
            'messages'     => $messages,
            'commonGroups' => $commonGroups
        ]);
    }



    public function getPrivateChat(Request $request, User $user)
    {
        $authUser = $request->user();

        $chat = Chat::whereHas('users', function ($q) use ($authUser) {
            $q->where('user_id', $authUser->id);
        })->whereHas('users', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->whereHas('users', function ($q) {
            $q->select('chat_id')
                ->groupBy('chat_id')
                ->havingRaw('COUNT(user_id) = 2');
        })->first();

        if (!$chat) {
            $chat = Chat::create();
            $chat->users()->attach([$authUser->id, $user->id]);
        }

        return redirect(route('chat.show', $chat));
    }

    public function sendMessage(Request $request, Chat $chat)
    {
        $request->validate(['body' => 'required|string']);
        $chat->messages()->create(['user_id' => $request->user()->id, 'body' => $request->body]);

        return back();
    }

    function createGroupForm(Request $request)
    {
        $users = User::where('id', '!=', $request->user()->id)->latest()->get();
        return view('chat.group-creation-form', compact('users'));
    }

    public function createGroup(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'members' => 'required|array',
            'members.*' => 'exists:users,id'
        ]);

        $membersIds = array_unique(array_merge([$request->user()->id], $data['members']));
        $chat = Chat::create(['name' => $data['name'], 'isPrivate' => false]);

        $chat->users()->attach($membersIds);


        return redirect(route('chat.show', $chat));
    }

    public function leaveGroupFrom(Chat $chat){
        return view('danger', ['chat' => $chat]);
    }

    public function leaveGroup(Request $request, Chat $chat)
    {
        $chat->users()->detach([$request->user()->id]);
        return redirect(route('chat'))->with(['status', 'You Left ' . $chat->name]);
    }
}
