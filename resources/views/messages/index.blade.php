@extends('layouts.app')

@section('title', 'Parents')

@section('content')

    <!-- Main content -->
    <div class="flex-1 flex flex-col   lg:mr-6 z-0 ">
        <!-- Header -->
        <header class="bg-white shadow-sm z-10 overflow-hidden">
            <div class="flex items-center justify-between px-4 sm:px-6 py-4">
                <h1 class="text-xl sm:text-xl font-semibold text-gray-800">
                    Messages
                </h1>
            </div>

        </header>

        <!-- Message section -->
        <div class="flex-1 flex flex-col md:flex-row bg-white ">
            <!-- Contact list -->
            <div class="w-full md:w-1/3 border-r border-gray-200 flex flex-col">
                <!-- Search -->
                <div class="p-4 border-b border-gray-200">
                    <div class="relative">
                        <input id="searchInput" type="text" placeholder="Rechercher un contact..."
                            class="w-full py-2 pl-10 pr-4 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all" />
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </div>


                <div id="users-container" class="flex-1 overflow-y-auto custom-scrollbar min-h-[80vh]">

                </div>
            </div>

            <!-- Conversation Area -->
            <div id="conversation-container" class="flex-1 flex flex-col md:flex max-h-[83vh]" style="display: none;">
                <!-- Header -->
                <div id="conversation-header"
                    class="p-4 border-b border-gray-200 flex items-center justify-between bg-white"></div>

                <!-- Messages -->
                <div
                    class=" flex-1 overflow-y-auto p-4 bg-[url('https://i.pinimg.com/600x315/8c/98/99/8c98994518b575bfd8c949e91d20548b.jpg')] flex flex-col ">
                    <div id="chat-box" class="hide-scrollbar flex-grow flex flex-col space-y-4 overflow-auto m-5"></div>
                </div>

                <!-- Message input -->
                <div class="border-t border-gray-200 p-4 bg-white">
                    <form class="flex items-end" id="chat-form">
                        <div class="flex-1 relative">
                            <textarea id="messageInput" placeholder="Écrivez votre message..."
                                class="w-full border border-gray-300 rounded-lg px-4 py-2 pr-12 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary resize-none transition-all"
                                rows="2" aria-label="Message"></textarea>
                        </div>
                        <button id="sendMessageBtn"
                            class="ml-4 px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-lg flex items-center">
                            <span>Envoyer</span>
                            <i class="fas fa-paper-plane ml-2"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Empty state -->
            <div id="empty-state" class="flex-1 flex flex-col items-center justify-center p-6">
                <div class="w-20 h-20 bg-primary-light/20 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-comments text-primary text-3xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-800 mb-2">Sélectionnez une conversation</h3>
                <p class="text-sm text-gray-500 text-center">
                    Choisissez un contact dans la liste pour afficher vos messages
                </p>
            </div>
        </div>
    </div>

    <!-- JavaScript for mobile sidebar toggle -->
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moment/locale/fr.js"></script>
    <script>
        moment.locale('fr');
        const authId = <?= Auth::id() ?>;
        let conversationId = null;
        const textarea = document.getElementById('messageInput');

        window.setCurrentConversationId = function(id) {
            conversationId = id;
        };

        const escapeHTML = (str) => {
            const div = document.createElement('div');
            div.innerText = str;
            return div.innerHTML;
        };

        document.addEventListener("DOMContentLoaded", function() {
            // initial sorting after page load
            reorderConversations();

            document.getElementById('chat-form').addEventListener('submit', function(e) {
                e.preventDefault();
                if (!textarea.value) {
                    return toastr.error("Message est vide.");
                }
                if (textarea.value.length >= 1000) {
                    return toastr.error("Le message ne doit pas dépasser 1000 caractères.");
                }

                fetch("{{ route('messages.send') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            conversation_id: conversationId,
                            body: textarea.value,
                            sender_id: authId
                        })
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.json();
                    })
                    .then(data => console.log(data))
                    .catch(error => console.error("Fetch error:", error));
                textarea.value = '';
            });

            function reorderConversations() {
                const conversationsContainer = document.querySelector('.flex-1.overflow-y-auto.custom-scrollbar');
                const conversationItems = Array.from(conversationsContainer.querySelectorAll(
                    '.border-b.border-gray-200.hover\\:bg-gray-50'));

                // Sort by data-last-message attribute (timestamp)
                conversationItems.sort((a, b) => {
                    const timeA = parseInt(a.getAttribute('data-last-message')) || 0;
                    const timeB = parseInt(b.getAttribute('data-last-message')) || 0;
                    return timeB - timeA; // Newest first
                });

                // Re-append in new order
                conversationItems.forEach(item => conversationsContainer.appendChild(item));
            }

            window.Echo.channel('chat')
                .listen('.message.sent', function(e) {
                    // Update last message display
                    const lastMessageElement = document.getElementById(
                        `last-message-${e.message.conversation.id}`);
                    const lastMessageTime = document.getElementById(
                        `last-message-time-${e.message.conversation.id}`)

                    if (lastMessageElement) {
                        const message = e.message.body
                        lastMessageElement.textContent = message.length > 30 ? message.slice(0, 30) + '...' :
                            message;
                    }
                    lastMessageTime.textContent = moment(e.message.created_at).format('HH:mm');

                    // Update conversation timestamp and reorder
                    const conversationElement = document.querySelector(
                        `[data-user-id="${e.message.sender_id}"], [data-user-id="${e.message.receiver_id}"]`
                    );
                    if (conversationElement) {
                        const timestamp = new Date(e.message.created_at).getTime();
                        conversationElement.setAttribute('data-last-message', timestamp);

                        const timeElement = conversationElement.querySelector('.text-xs:last-child');
                        if (timeElement) {
                            timeElement.textContent = moment(e.message.created_at).format('HH:mm');
                        }

                        reorderConversations();
                    }

                    if (e.message.conversation_id !== conversationId) return;

                    const chatBox = document.getElementById('chat-box');
                    const isSender = e.message.sender_id === authId;

                    let sender = e.message.conversation.sender;
                    let receiver = e.message.conversation.receiver;

                    if (receiver.id == authId) {
                        receiver = e.message.conversation.sender;
                        sender = e.message.conversation.receiver;
                    } else {
                        sender = e.message.conversation.sender;
                        receiver = e.message.conversation.receiver;
                    }

                    const senderProfileImage = sender?.profile_image ?? null;
                    const profileImage = receiver?.profile_image ?? null;

                    const getInitials = (name) => {
                        const parts = name.trim().split(' ');
                        return (parts[0].charAt(0) + (parts[1]?.charAt(0) || '')).toUpperCase();
                    };

                    const senderInitials = getInitials(sender?.name || '');
                    const receiverInitials = getInitials(receiver?.name || '');

                    const messageHtml = isSender ?
                        `<div class="flex items-start justify-end max-w-3xl ml-auto">
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 p-3 rounded-lg shadow-sm min-w-[10vw] max-w-[30vw] flex flex-col">
                        <p class="text-sm text-white">${escapeHTML(e.message.body)}</p>
                        <span class="text-xs text-gray-100 mt-1 self-end">${moment(e.message.created_at).format("HH:mm")}</span>
                    </div>
                    <div class="w-8 h-8 bg-blue-400 text-white rounded-full flex items-center justify-center ml-2 mt-1 flex-shrink-0 ${senderProfileImage ? '' : 'bg-green-500 text-white'}">
                        ${senderProfileImage 
                            ? `<img src="storage/${senderProfileImage}" alt="${senderInitials}" class="w-full h-full rounded-full object-cover" />` 
                            : `<span class="text-xs font-semibold">${senderInitials}</span>`}
                    </div>
                </div>` :
                        `<div class="flex items-start">
                <div class="w-8 h-8 rounded-full flex items-center justify-center mr-2 mt-1 flex-shrink-0 ${profileImage ? '' : 'bg-green-500 text-white'}">
                    ${profileImage 
                        ? `<img src="storage/${profileImage}" alt="${name}" class="w-full h-full rounded-full object-cover" />` 
                        : `<span class="text-xs font-semibold">${receiverInitials}</span>`}
                </div>
                <div class="bg-white p-3 rounded-lg shadow-sm min-w-[10vw] max-w-[30vw] flex flex-col">
                    <p class="text-sm text-gray-800">${escapeHTML(e.message.body)}</p>
                    <span class="text-xs text-gray-500 mt-1 self-end">${moment(e.message.created_at).format("HH:mm")}</span>
                </div>
            </div>`;

                    chatBox.innerHTML += messageHtml;
                    chatBox.scrollTop = chatBox.scrollHeight;
                });
        });

function handleCreateConversation(id, auth_id) {
    console.log(id, auth_id);

    fetch("{{ route('conversations.store') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                sender_id: auth_id,
                receiver_id: id
            })
        })
        .then(async response => {
            
            
            const data = await response.json();
            if (!response.ok) {
                console.error("Erreur serveur :", data.error);
                console.log("Trace :", data.trace ?? "Pas de trace disponible");
                throw new Error(data.error || 'Erreur inconnue');
            }
            return data;
        })
        .then(data => {
            let receiver = data.conversation.receiver;
            let sender = data.conversation.sender;

            if (receiver.id == authId) {
                receiver = data.conversation.sender;
                sender = data.conversation.receiver;
            } else {
                sender = data.conversation.sender;
                receiver = data.conversation.receiver;
            }

            const profileImage = receiver.profile_image ?? null;
            const name = receiver.name || 'Utilisateur';
            const senderProfileImage = sender?.profile_image ?? null;
            const senderName = sender?.name || 'Utilisateur';

            const getInitials = (fullName) => {
                const parts = fullName.trim().split(' ');
                return (parts[0].charAt(0) + (parts[1]?.charAt(0) || '')).toUpperCase();
            };

            const initials = getInitials(name);
            const senderInitials = getInitials(senderName);

            conversationId = data.conversation.id;
            document.getElementById('conversation-container').style.display = 'flex';
            document.getElementById('empty-state').style.display = 'none';

            const header = document.getElementById('conversation-header');
            header.innerHTML = `
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center mr-3 ${profileImage ? '' : 'bg-green-500 text-white'}">
                        ${profileImage 
                            ? `<img src="storage/${profileImage}" alt="${name}" class="w-full h-full rounded-full object-cover" />`
                            : `<span class="text-lg font-semibold">${initials}</span>`}
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">${name}</p>
                        <p class="text-xs text-gray-500">${data.message.receiver_role ?? ''}</p>
                    </div>
                </div>
            `;

            const chatBox = document.getElementById('chat-box');
            chatBox.innerHTML = '';

            if (data.conversation.messages && data.conversation.messages.length > 0) {
                let currentDate = null;
                
                data.conversation.messages.forEach((msg, index) => {
                    const messageDate = new Date(msg.created_at);
                    const messageDay = messageDate.toDateString();
                    const isToday = isSameDay(new Date(), messageDate);
                    
                    // Ajouter un séparateur de date si nécessaire
                    if (currentDate !== messageDay) {
                        currentDate = messageDay;
                        const dateSeparator = document.createElement('div');
                        dateSeparator.className = 'flex justify-center my-4';
                        
                        const dateLabel = document.createElement('div');
                        dateLabel.className = 'bg-gray-200 text-gray-600 text-xs px-3 py-1 rounded-full';
                        dateLabel.textContent = isToday ? 'Aujourd\'hui' : formatMessageDate(messageDate);
                        
                        dateSeparator.appendChild(dateLabel);
                        chatBox.appendChild(dateSeparator);
                    }

                    const isSender = msg.sender_id === auth_id;
                    const messageHtml = isSender ?
                        `<div class="flex items-start justify-end max-w-3xl ml-auto">
                            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 p-3 rounded-lg shadow-sm min-w-[10vw] max-w-[30vw] flex flex-col">
                                <p class="text-sm text-white">${escapeHTML(msg.body)}</p>
                                <span class="text-xs text-gray-100 mt-1 self-end">${moment(msg.created_at).format("HH:mm")}</span>
                            </div>
                            <div class="w-8 h-8 bg-blue-400 text-white rounded-full flex items-center justify-center ml-2 mt-1 flex-shrink-0 ${senderProfileImage ? '' : 'bg-green-500 text-white'}">
                                ${senderProfileImage 
                                    ? `<img src="storage/${senderProfileImage}" alt="${senderInitials}" class="w-full h-full rounded-full object-cover" />` 
                                    : `<span class="text-xs font-semibold">${senderInitials}</span>`}
                            </div>
                        </div>` :
                        `<div class="flex items-start">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center mr-2 mt-1 flex-shrink-0 ${profileImage ? '' : 'bg-green-500 text-white'}">
                                ${profileImage 
                                    ? `<img src="storage/${profileImage}" alt="${name}" class="w-full h-full rounded-full object-cover" />` 
                                    : `<span class="text-xs font-semibold">${initials}</span>`}
                            </div>
                            <div class="bg-white p-3 rounded-lg shadow-sm min-w-[10vw] max-w-[30vw] flex flex-col">
                                <p class="text-sm text-gray-800">${escapeHTML(msg.body)}</p>
                                <span class="text-xs text-gray-500 mt-1 self-end">${moment(msg.created_at).format("HH:mm")}</span>
                            </div>
                        </div>`;
                    
                    const messageDiv = document.createElement('div');
                    messageDiv.innerHTML = messageHtml;
                    chatBox.appendChild(messageDiv);
                });

                // Scroll to bottom after loading messages
                chatBox.scrollTop = chatBox.scrollHeight;
            } else {
                chatBox.innerHTML = `<p class="text-center text-gray-500">Aucun message pour le moment.</p>`;
            }
        })
        .catch(error => {
            console.error("Fetch error:", error.message);
            toastr.error("Erreur lors de la création de la conversation");
        });
}

// Helper functions for date formatting
function isSameDay(date1, date2) {
    return date1.getFullYear() === date2.getFullYear() &&
           date1.getMonth() === date2.getMonth() &&
           date1.getDate() === date2.getDate();
}

function formatMessageDate(date) {
    const now = new Date();
    const yesterday = new Date(now);
    yesterday.setDate(yesterday.getDate() - 1);
    
    if (isSameDay(date, yesterday)) {
        return 'Hier';
    }
    
    // Si c'est dans les 7 derniers jours, afficher le jour de la semaine
    const lastWeek = new Date(now);
    lastWeek.setDate(lastWeek.getDate() - 7);
    if (date > lastWeek) {
        return date.toLocaleDateString('fr-FR', { weekday: 'long' });
    }
    
    // Sinon, afficher la date complète
    return date.toLocaleDateString('fr-FR', {
        day: 'numeric',
        month: 'long',
        year: date.getFullYear() !== now.getFullYear() ? 'numeric' : undefined
    });
}
        document.addEventListener("DOMContentLoaded", function() {
    let allUsers = [];
    const container = document.getElementById('users-container');

    fetch('/messages/related-users')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log(data);
            
            if (data.status === 'success') {
                allUsers = data.users;
                renderUsers(allUsers); // Affichage initial

                // Ajouter l'écouteur sur la barre de recherche
                const searchInput = document.getElementById('searchInput');
                searchInput.addEventListener('input', function() {
                    const searchValue = this.value.toLowerCase();
                    const filteredUsers = allUsers.filter(user => {
                        const fullName = `${user.first_name} ${user.last_name}`.toLowerCase();
                        return fullName.includes(searchValue);
                    });
                    renderUsers(filteredUsers);
                });
            } 
            else if (data.status === 'error') {
                // Afficher le message d'erreur
                showErrorMessage(data.message);
            }
        })
        .catch(error => {
            console.error('Erreur lors du chargement des utilisateurs :', error);
            showErrorMessage("Une erreur s'est produite lors du chargement des contacts");
        });

    function renderUsers(users) {
        container.innerHTML = '';

        if (users.length === 0) {
            container.innerHTML = `
                <div class="p-8 text-center text-gray-500">
                    <i class="fas fa-user-friends text-2xl mb-2"></i>
                    <p>Aucun contact disponible</p>
                </div>
            `;
            return;
        }

        users.forEach((user, index) => {
            const initials = (user.first_name?.charAt(0) || '') + (user.last_name?.charAt(0) || '');
            const image = user.user?.profile_image ? `/storage/${user.user.profile_image}` : null;
            const lastMessage = user.last_message 
                ? (user.last_message.length > 30 
                    ? user.last_message.slice(0, 30) + '...' 
                    : user.last_message) 
                : 'Aucun message pour le moment.';
            const time = user.last_message_time 
                ? new Date(user.last_message_time).toLocaleTimeString('fr-FR', { 
                    hour: '2-digit', 
                    minute: '2-digit' 
                }) 
                : '';

            const div = document.createElement('div');
            div.className = `border-b border-gray-200 hover:bg-gray-50 cursor-pointer ${
                index === 0 ? 'bg-primary-light/5' : ''
            } transition-colors`;
            div.innerHTML = `
                <div class="p-4" onclick="handleCreateConversation(${user.user_id}, ${authId})">
                    <div class="flex items-center justify-between mb-1">
                        <div class="flex items-center w-full">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center mr-3 flex-shrink-0 ${
                                image ? '' : 'bg-green-500 text-white'
                            }">
                                ${
                                    image 
                                        ? `<img src="${image}" alt="${initials}" class="w-full h-full rounded-full object-cover" />`
                                        : `<span>${initials.toUpperCase()}</span>`
                                }
                            </div>
                            <div class="min-w-0 flex w-full items-center justify-between">
                                <div class="flex flex-col">
                                    <p class="font-medium text-gray-800 truncate">
                                        ${user.first_name} ${user.last_name}
                                    </p>
                                    <p id="last-message-${user.conversation?.id}" class="text-xs">
                                        ${lastMessage}
                                    </p>
                                </div>
                                <span id="last-message-time-${user.conversation?.id}" class="text-xs">${time}</span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            container.appendChild(div);
        });
    }

    function showErrorMessage(message) {
        container.innerHTML = `
            <div class="p-8 text-center text-gray-500">
                <i class="fas fa-exclamation-triangle text-2xl mb-2 text-yellow-500"></i>
                <p class="font-medium">${message}</p>
                <p class="text-sm mt-2">Veuillez réessayer plus tard</p>
            </div>
        `;
    }
});
    </script>

@endsection
