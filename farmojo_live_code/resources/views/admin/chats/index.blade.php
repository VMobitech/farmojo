@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <!-- Left Side: Chats List -->
        <div class="col-md-4 border-right pr-3" style="height: 85vh; overflow-y: auto; background:white; padding-left:15px;">
            <h5 class="mb-3"><b>Chats</b></h5>
            <div class="list-group" id="chat-list">
                @foreach($chats as $chat)
                    @php
                        // Sender
                        $user1 = $chat->sender_id == 0
                            ? \App\Models\User::find(1)
                            : $chat->sender;
                        $user1->name = $user1->name ?? 'Unknown';
                        $user1->profile_image = $user1->profile_image ? asset($user1->profile_image) : asset('default-avatar.png');

                        // Receiver
                        $user2 = $chat->receiver_id == 0
                            ? \App\Models\User::find(1)
                            : $chat->receiver;
                        $user2->name = $user2->name ?? 'Unknown';
                        $user2->profile_image = $user2->profile_image ? asset($user2->profile_image) : asset('default-avatar.png');

                        // Last message text
                        if ($chat->file_path) {
                            if (str_starts_with($chat->file_type, 'image')) $lastMsgText = '📷 Photo';
                            elseif ($chat->file_type === 'application/pdf') $lastMsgText = '📄 PDF';
                            else $lastMsgText = '📂 File';
                        } else $lastMsgText = $chat->message ?? '';
                    @endphp

                    <a href="javascript:void(0);" 
                       style="border-radius:8px; border:1px solid green; margin-bottom:10px;"
                       onclick="loadChat({{ $chat->sender_id }}, {{ $chat->receiver_id }})"
                       class="list-group-item list-group-item-action d-flex align-items-center">
                        <div class="mr-2">
                            <img src="{{ $user1->profile_image }}" class="rounded-circle" style="width:35px; height:35px; object-fit:cover;">
                            <img src="{{ $user2->profile_image }}" class="rounded-circle ml-n2 border border-white" style="width:35px; height:35px; object-fit:cover;">
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-1">{{ $user1->name }} & {{ $user2->name }}</h6>
                                <small class="text-muted"><b>{{ $chat->delivered_at ? $chat->delivered_at->diffForHumans() : '' }}</b></small>
                            </div>
                            <p class="mb-0 text-truncate" style="max-width: 250px;">{{ $lastMsgText }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Right Side: Messages -->
        <div class="col-md-8 d-flex flex-column pl-3" style="height: 85vh; padding-right:15px;">
            <div id="chat-window" class="flex-grow-1 overflow-auto border rounded p-3 bg-white">
                <h5 class="text-muted text-center mt-5">Select a chat to view messages</h5>
            </div>

            <!-- Chat Input (only for admin chats) -->
            <div id="chat-footer" class="mt-2 d-none">
                <form id="chat-form" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="sender_id" id="sender_id">
                    <input type="hidden" name="receiver_id" id="receiver_id">

                    <div class="d-flex align-items-center rounded-pill p-2" style="background:#fff; border:2px solid #28a745;">
                        <label class="mb-0 mr-2" style="cursor:pointer;">
                            ➕
                            <input type="file" name="file" id="chat-file" hidden>
                        </label>
                        <input type="text" name="message" id="chat-message" class="form-control border-0"
                               placeholder="Type a message..." style="box-shadow:none;">
                        <button type="submit" class="btn btn-link text-success ml-2">➤</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentUser1 = null;
let currentUser2 = null;

// Load chat messages
function loadChat(user1, user2) {
    currentUser1 = user1;
    currentUser2 = user2;

    document.getElementById("chat-window").innerHTML = "<p>Loading messages...</p>";

    fetch("{{ url('/admin/chats/messages') }}/" + user1 + "/" + user2)
        .then(res => res.json())
        .then(data => {
            if (data.status === "200") {
                let html = `<div class="chat-header d-flex align-items-center p-2">
                                <img src="${data.users.user1.profile_image ?? '{{ asset('default-avatar.png') }}'}" class="rounded-circle mr-2" style="width:35px; height:35px; object-fit:cover;">
                                <b>${data.users.user1.name}</b>
                                <span class="mx-2">&</span>
                                <img src="${data.users.user2.profile_image ?? '{{ asset('default-avatar.png') }}'}" class="rounded-circle mr-2" style="width:35px; height:35px; object-fit:cover;">
                                <b>${data.users.user2.name}</b>
                            </div>
                            <div class="chat-body" style="height:65vh; overflow-y:auto;">`;

                data.messages.forEach(msg => {
                    let content = '';
                    if (msg.file_url) {
                        if (msg.file_type && msg.file_type.startsWith("image")) {
                            content = `<img src="${msg.file_url}" style="max-width:200px; border-radius:5px;" class="mb-2">`;
                        } else {
                            content = `<a href="${msg.file_url}" target="_blank">📂 File</a>`;
                        }
                    }
                    if (msg.message) content += `<div>${msg.message}</div>`;

                    html += `<div class="d-flex mb-3 ${msg.sender_id === 0 ? 'flex-row-reverse' : 'flex-row'}">
                                    <img src="${msg.sender_image}" class="rounded-circle mr-2 ml-2" style="width:40px; height:40px; object-fit:cover;">
                                    <div>
                                        <div class="p-2 rounded" style="background:${msg.sender_id === 0 ? '#dcf8c6' : '#f8f9fa'}; max-width:250px; word-wrap:break-word;">
                                            ${content}
                                        </div>
                                        <div>
                                            <small class="text-muted">
                                                <b>${
                                                    msg.seen_at 
                                                        ? 'Seen at ' + msg.seen_at 
                                                        : 'Sent at ' + (msg.delivered_at ?? '')
                                                }</b>
                                            </small>
                                        </div>
                                    </div>
                                </div>`;


                });

                html += "</div>";
                document.getElementById("chat-window").innerHTML = html;

                // Show input only if admin involved
                if (user1 === 0 || user2 === 0) {
                    document.getElementById("chat-footer").classList.remove("d-none");
                    document.getElementById("sender_id").value = 0; // admin
                    document.getElementById("receiver_id").value = (user1 === 0 ? user2 : user1);
                } else {
                    document.getElementById("chat-footer").classList.add("d-none");
                }
            }
        })
        .catch(err => {
            console.error("Error:", err);
            document.getElementById("chat-window").innerHTML = "<p>Error loading chat.</p>";
        });
}

// Send message
document.getElementById("chat-form").addEventListener("submit", function(e) {
    e.preventDefault();
    let formData = new FormData(this);
    formData.append('_token', '{{ csrf_token() }}');

    fetch("{{ url('admin/chats/send/admin') }}", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.status == 200) {
            document.getElementById("chat-message").value = "";
            document.getElementById("chat-file").value = "";
            loadChat(currentUser1, currentUser2); // reload messages
        } else {
            console.error("Error sending message:", data.message);
        }
    })
    .catch(err => console.error("Fetch error:", err));
});
</script>

<style>
.chat-header {
    background-color: #e4e4e4;
    border: 2px solid green; 
    border-radius: 7px 7px 0 0;
}
.chat-body {
    background: url('{{ asset('uploads/wallpaper.png') }}');
    background-size: cover;
    padding: 10px;
}
</style>
@endpush
