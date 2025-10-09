// Global variables
let currentChatType = "private";
let currentChat = null;

// Sample data
// const groupChats = [
//   { id: 1, name: "Team Alpha", preview: "John: Let's meet at 3 PM" },
//   { id: 2, name: "Project Beta", preview: "Sarah: Updated the docs" },
//   {
//     id: 3,
//     name: "General Discussion",
//     preview: "Mike: Anyone free for lunch?",
//   },
// ];

// const privateChats = [
//   { id: 1, name: "Alice Johnson", preview: "Thanks for the help!" },
//   { id: 2, name: "Bob Smith", preview: "See you tomorrow" },
//   { id: 3, name: "Carol Davis", preview: "Great work on the project" },
// ];

const sampleMessages = {
  groups: {
    1: [
      {
        sender: "John Doe",
        content: "Hey everyone, let's meet at 3 PM for the project review.",
        time: "2:45 PM",
      },
      {
        sender: "Sarah Wilson",
        content: "Sounds good! I'll prepare the presentation.",
        time: "2:47 PM",
      },
      {
        sender: "Mike Brown",
        content: "I might be 5 minutes late, but I'll be there.",
        time: "2:50 PM",
      },
    ],
    2: [
      {
        sender: "Sarah Wilson",
        content: "I've updated the documentation with the latest changes.",
        time: "1:30 PM",
      },
      {
        sender: "Tom Anderson",
        content: "Perfect! I'll review it this afternoon.",
        time: "1:35 PM",
      },
    ],
    3: [
      {
        sender: "Mike Brown",
        content: "Anyone free for lunch today?",
        time: "12:15 PM",
      },
      {
        sender: "Lisa Garcia",
        content: "I'm in! Where should we go?",
        time: "12:18 PM",
      },
      {
        sender: "Mike Brown",
        content: "How about that new Italian place?",
        time: "12:20 PM",
      },
    ],
  },
  private: {
    1: [
      {
        sender: "Alice Johnson",
        content: "Thanks for helping me with the code review!",
        time: "3:20 PM",
      },
      {
        sender: "You",
        content: "No problem! Happy to help anytime.",
        time: "3:22 PM",
      },
      {
        sender: "Alice Johnson",
        content: "I really appreciate it. Let me know if you need anything.",
        time: "3:25 PM",
      },
    ],
    2: [
      {
        sender: "Bob Smith",
        content: "Are we still on for the meeting tomorrow?",
        time: "4:10 PM",
      },
      {
        sender: "You",
        content: "Yes, 10 AM in conference room B.",
        time: "4:12 PM",
      },
      {
        sender: "Bob Smith",
        content: "Perfect, see you then!",
        time: "4:15 PM",
      },
    ],
    3: [
      {
        sender: "Carol Davis",
        content: "Great work on the project presentation!",
        time: "5:30 PM",
      },
      {
        sender: "You",
        content: "Thank you! I'm glad it went well.",
        time: "5:32 PM",
      },
    ],
  },
};

const samplePosts = [
  {
    title: "Welcome to the new dashboard!",
    content:
      "We've updated our dashboard with a fresh new look and improved functionality. Explore the new features and let us know what you think!",
    time: "2 hours ago",
  },
  {
    title: "Team meeting scheduled for tomorrow",
    content:
      "Don't forget about our weekly team meeting tomorrow at 10 AM. We'll be discussing the upcoming project milestones and sprint planning.",
    time: "4 hours ago",
  },
  {
    title: "New feature: Real-time notifications",
    content:
      "You can now receive real-time notifications for important updates. Check your notification settings to customize what alerts you want to receive.",
    time: "1 day ago",
  },
  {
    title: "System maintenance scheduled",
    content:
      "We'll be performing routine system maintenance this weekend from 2 AM to 4 AM EST. During this time, some features may be temporarily unavailable.",
    time: "2 days ago",
  },
  {
    title: "Q3 Performance Review Results",
    content:
      "The Q3 performance reviews have been completed. Individual feedback sessions will be scheduled over the next two weeks. Great job everyone!",
    time: "3 days ago",
  },
];

// Utility functions
function togglePassword(inputId) {
  const input = document.getElementById(inputId);
  const button = input.nextElementSibling;
  const icon = button.querySelector(".eye-icon");

  if (input.type === "password") {
    input.type = "text";
    icon.textContent = "🙈";
  } else {
    input.type = "password";
    icon.textContent = "👁️";
  }
}

function showNotification(message, type = "success") {
  // Create notification element
  const notification = document.createElement("div");
  notification.className = `notification ${type}`;
  notification.textContent = message;
  notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        background: ${type === "success" ? "#10b981" : "#ef4444"};
        color: white;
        border-radius: 8px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        animation: slideIn 0.3s ease-out;
    `;

  document.body.appendChild(notification);

  // Remove notification after 3 seconds
  setTimeout(() => {
    notification.style.animation = "slideOut 0.3s ease-in";
    setTimeout(() => {
      document.body.removeChild(notification);
    }, 500);
  }, 5000);
}

setTimeout(() => {
  let message = document.getElementById("status-message");
  message.style.animation = "slideOut 0.3s ease-in";
  setTimeout(() => {
    if (message) message.remove();
  }, 200);
}, 2000);

// Form validation and submission
function handleFormSubmission(formId, successMessage, redirectUrl = null) {
  const form = document.getElementById(formId);
  if (!form) return;

  form.addEventListener("submit", (e) => {
    e.preventDefault();

    // Basic validation
    const inputs = form.querySelectorAll("input[required]");
    let isValid = true;

    inputs.forEach((input) => {
      if (!input.value.trim()) {
        isValid = false;
        input.style.borderColor = "#ef4444";
      } else {
        input.style.borderColor = "#d1d5db";
      }
    });

    // Password confirmation validation
    const password = form.querySelector('input[name="password"]');
    const password_confirmation = form.querySelector(
      'input[name="password_confirmation"], input[name="confirmNewPassword"]'
    );

    if (
      password &&
      password_confirmation &&
      password.value !== password_confirmation.value
    ) {
      isValid = false;
      password_confirmation.style.borderColor = "#ef4444";
      showNotification("Passwords do not match", "error");
      return;
    }

    if (isValid) {
      showNotification(successMessage);
      if (redirectUrl) {
        setTimeout(() => {
          window.location.href = redirectUrl;
        }, 1500);
      }
    } else {
      showNotification("Please fill in all required fields", "error");
    }
  });
}

// Dashboard functions
function loadPosts() {
  const postsFeed = document.getElementById("postsFeed");
  if (!postsFeed) return;

  postsFeed.innerHTML = "";

  samplePosts.forEach((post) => {
    const postElement = document.createElement("div");
    postElement.className = "post-card";
    postElement.innerHTML = `
            <div class="post-header">
                <h3 class="post-title">${post.title}</h3>
                <span class="post-time">${post.time}</span>
            </div>
            <div class="post-content">${post.content}</div>
        `;
    postsFeed.appendChild(postElement);
  });
}

// Chat functions
function switchTab(type) {
  currentChatType = type;

  // Update tab buttons
  document.querySelectorAll(".tab-btn").forEach((btn) => {
    btn.classList.remove("active");
  });
  event.target.classList.add("active");

  // Load chat list
  loadChatList();

  // Clear current chat
  clearChat();
}

function loadChatList() {
  const chatList = document.getElementById("chatList");
  if (!chatList) return;

  chatList.innerHTML = "";

  const chats = currentChatType === "groups" ? groupChats : privateChats;

  chats.forEach((chat) => {
    const chatElement = document.createElement("div");
    chatElement.className = "chat-item";
    chatElement.onclick = () => selectChat(chat.id);
    chatElement.innerHTML = `
            <div class="chat-name">${chat.name}</div>
            <div class="chat-preview">${chat.preview}</div>
        `;
    chatList.appendChild(chatElement);
  });
}

function selectChat(chatId) {
  currentChat = chatId;

  // Update active chat item
  document.querySelectorAll(".chat-item").forEach((item) => {
    item.classList.remove("active");
  });
  event.target.closest(".chat-item").classList.add("active");

  // Load messages
  loadMessages();

  // Show chat input
  document.getElementById("chatInput").style.display = "flex";

  // Update chat header
  const chats = currentChatType === "groups" ? groupChats : privateChats;
  const chat = chats.find((c) => c.id === chatId);
  document.getElementById("chatHeader").innerHTML = `<h3>${chat.name}</h3>`;
}

function loadMessages() {
  const chatMessages = document.getElementById("chatMessages");
  if (!chatMessages || !currentChat) return;

  chatMessages.innerHTML = "";

  const messages = sampleMessages[currentChatType][currentChat] || [];

  messages.forEach((message) => {
    const messageElement = document.createElement("div");
    messageElement.className = "message";
    messageElement.innerHTML = `
            <div class="message-header">
                <span class="message-sender">${message.sender}</span>
                <span class="message-time">${message.time}</span>
            </div>
            <div class="message-content">${message.content}</div>
        `;
    chatMessages.appendChild(messageElement);
  });

  // Scroll to bottom
  chatMessages.scrollTop = chatMessages.scrollHeight;
}

function sendMessage() {
  const messageInput = document.getElementById("messageInput");
  const messageText = messageInput.value.trim();

  if (!messageText || !currentChat) return;

  // Add message to current chat
  if (!sampleMessages[currentChatType][currentChat]) {
    sampleMessages[currentChatType][currentChat] = [];
  }

  const newMessage = {
    sender: "You",
    content: messageText,
    time: new Date().toLocaleTimeString([], {
      hour: "2-digit",
      minute: "2-digit",
    }),
  };

  sampleMessages[currentChatType][currentChat].push(newMessage);

  // Clear input
  messageInput.value = "";

  // Reload messages
  loadMessages();
}

function clearChat() {
  document.getElementById("chatMessages").innerHTML = `
        <div class="no-chat-selected">
            <p>Select a chat to start messaging</p>
        </div>
    `;
  document.getElementById("chatInput").style.display = "none";
  document.getElementById("chatHeader").innerHTML = "<h3>Select a chat</h3>";
  currentChat = null;
}

// Profile functions
function confirmDelete() {
  if (
    confirm(
      "Are you sure you want to delete your account? This action cannot be undone."
    )
  ) {
    window.location.href = profileDeleteRoute;
  }
}

// Initialize page-specific functionality
document.addEventListener("DOMContentLoaded", () => {
  const currentPage = window.location.pathname.split("/").pop() || "index.html";

  // Initialize forms
  handleFormSubmission("loginForm", "Login successful!", loginAttpemt);
  handleFormSubmission(
    "registerForm",
    "Account created successfully!",
    registerAttpemt
  );
  handleFormSubmission("forgotPasswordForm", "Reset link sent to your email!");
  handleFormSubmission(
    "resetPasswordForm",
    "Password reset successfully!",
    "index.html"
  );
  handleFormSubmission("profileForm", "Profile updated successfully!");
  handleFormSubmission("changePasswordForm", "Password changed successfully!");
  handleFormSubmission(
    "deleteAccountForm",
    "Account deleted successfully!",
    "index.html"
  );

  // Page-specific initialization
  switch (currentPage) {
    case "dashboard.html":
      loadPosts();
      break;
    case "chat.html":
      loadChatList();
      // Add enter key support for message input
      const messageInput = document.getElementById("messageInput");
      if (messageInput) {
        messageInput.addEventListener("keypress", (e) => {
          if (e.key === "Enter") {
            sendMessage();
          }
        });
      }
      break;
  }
});

// Add CSS animations
const style = document.createElement("style");
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Save scroll position before form submission
window.addEventListener("beforeunload", function () {
  localStorage.setItem("scrollY", window.scrollY);
});

// Restore scroll position after reload
window.addEventListener("load", function () {
  const scrollY = localStorage.getItem("scrollY");
  if (scrollY !== null) {
    window.scrollTo(0, parseInt(scrollY));
    localStorage.removeItem("scrollY");
  }
});

document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".form-with-loader").forEach(function (form) {
    form.addEventListener("submit", function () {
      const loader = form.querySelector(".form-loader");
      const button = form.querySelector('button[type="submit"]');

      if (loader) loader.classList.remove("loader-hidden");
      if (button) button.disabled = true;
    });
  });
});

function updatePost(button) {
  let postDiv = button.closest(".edit-post-container");
  let postEditForm = postDiv.querySelector(".post-edit-form");
  postEditForm.classList.toggle("hidden");
}

function deletePost(button) {
  let postDiv = button.closest(".edit-post-container");
  let postEditForm = postDiv.querySelector(".post-delete-form");
  postEditForm.classList.toggle("hidden");
}

let dropDown = document.querySelector(".drop-down");
let dropDownBtn = document.querySelector(".nav-menu-ctn");

dropDownBtn.addEventListener("click", (e) => {
  e.stopPropagation();
  dropDown.classList.toggle("drop-down-active");
});

document.body.addEventListener("click", (e) => {
  if (!dropDown.contains(e.target) && !dropDownBtn.contains(e.target))
    dropDown.classList.remove("drop-down-active");
});

let activeChats = JSON.parse(localStorage.getItem("active-chat"));

let privateChatBtn = document.querySelector(".private-chats-btn");
let groupChatBtn = document.querySelector(".group-chats-btn");
let privateChatCtn = document.querySelector(".private-chats");
let groupChatCtn = document.querySelector(".group-chats");

let chatType = localStorage.getItem("chatType") || "private";

if (chatType === "private") {
  groupChatCtn.classList.add("hidden");
  privateChatCtn.classList.remove("hidden");

  privateChatBtn.classList.add("active");
  groupChatBtn.classList.remove("active");
} else {
  privateChatBtn.classList.remove("active");
  groupChatBtn.classList.add("active");

  privateChatCtn.classList.add("hidden");
  groupChatCtn.classList.remove("hidden");
}

privateChatBtn.addEventListener("click", () => {
  groupChatCtn.classList.add("hidden");
  privateChatCtn.classList.remove("hidden");

  privateChatBtn.classList.add("active");
  groupChatBtn.classList.remove("active");
  localStorage.setItem("chatType", "private");
});

groupChatBtn.addEventListener("click", () => {
  privateChatBtn.classList.remove("active");
  groupChatBtn.classList.add("active");

  privateChatCtn.classList.add("hidden");
  groupChatCtn.classList.remove("hidden");
  localStorage.setItem("chatType", "group");
});

let sidebarIsActive = false;

document.querySelector(".chat-back-icon").addEventListener("click", () => {
  document
    .querySelector(".chat-sidebar")
    .classList.toggle("chat-sidebar-active");
  sidebarIsActive = true;
});

if (sidebarIsActive) {
  document.querySelector(".chat-back-icon").addEventListener("click", () => {
    document
      .querySelector(".chat-sidebar")
      .classList.remove("chat-sidebar-active");
    sidebarIsActive = false;
  });
}

let chatBtns = document.querySelectorAll(".chat-item");

chatBtns.forEach((chatBtn) => {
  chatBtn.addEventListener("click", () => {
    document
      .querySelector(".chat-sidebar")
      .classList.remove("chat-sidebar-active");
  });
});

let chatMenuBtn = document.querySelector(".chat-menu-icon");
let closeChatMenuBtn = document.querySelector(".chat-details-cancle-btn");
let chatMenuCtn = document.querySelector(".chat-details-container");




chatMenuBtn.addEventListener("click", () => {
  chatMenuCtn.classList.toggle("chat-details-container-active");
});


closeChatMenuBtn.addEventListener('click', () => {
  chatMenuCtn.classList.toggle("chat-details-container-active");
})