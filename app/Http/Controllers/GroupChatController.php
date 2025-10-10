<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;

class GroupChatController extends Controller
{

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

    public function leaveGroupFrom(Chat $chat)
    {
        return view('chat.danger', ['chat' => $chat]);
    }

    public function leaveGroup(Request $request, Chat $chat)
    {
        $chat->users()->detach([$request->user()->id]);
        return redirect(route('chat'))->with('status', 'You Left ' . $chat->name);
    }

    public function updateGroupForm(Request $request, Chat $chat)
    {
        $users = User::where('id', '!=', $request->user()->id)->latest()->get();

        return view('chat.group-edit-form', compact('chat', 'users'));
    }

    public function updateGroup(Request $request, Chat $chat)
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'members' => ['required', 'array'],
            'members.*' => ['exists:users,id']
        ]);

        $membersIds = array_unique(array_merge([$request->user()->id], $validated['members']));

        $chat->users()->sync($membersIds);
        
        return redirect(route('chat.show', $chat->id))->with('status', 'Group Updated Successfully');
    }
}
