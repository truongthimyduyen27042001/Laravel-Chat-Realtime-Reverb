<div class="min-h-[calc(100vh-100px)] bg-gradient-to-br from-slate-50 to-blue-50">
    <!-- Header Section -->
    <div class="bg-white shadow-sm border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ __('Chat') }}</h1>
                    <p class="text-sm text-gray-600 mt-1">{{ __('Kết nối với đồng nghiệp của bạn') }}</p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                    <span class="text-sm text-gray-600">Trực tuyến</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Chat Container -->
    <div class="max-w-7xl mt-6 h-[calc(100vh - 150px)]" style="height: calc(100vh - 150px);">
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden h-full">
            <div class="flex h-full">
                <!-- Left Sidebar - User List -->
                <div class="w-80 bg-gray-50 border-r border-gray-100 flex flex-col">
                    <!-- Search Header -->
                    <div class="p-4 bg-white border-b border-gray-100">
                        <div class="relative">
                            <input 
                                wire:model.live="searchQuery"
                                type="text" 
                                placeholder="Tìm kiếm người dùng..." 
                                class="w-full pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                            >
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Users List -->
                    <div class="flex-1 overflow-y-auto">
                        @forelse($users as $user)
                            <div 
                                wire:click="selectUser({{ $user->id }})"
                                class="user-item p-3 cursor-pointer {{ $selectedUser && $selectedUser->id === $user->id ? 'active' : '' }}"
                                >
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-9 h-9 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-medium text-xs shadow-sm">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $user->name }}</p>
                                        <p class="text-xs text-gray-500 truncate">{{ $user->email }}</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="w-2 h-2 bg-green-400 rounded-full shadow-sm"></div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center text-gray-500">
                                <svg class="mx-auto h-8 w-8 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <p class="text-sm">Không tìm thấy người dùng</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Right Side - Chat Area -->
                <div class="flex-1 flex flex-col">
                    @if($selectedUser)
                        <!-- Chat Header -->
                        <div class="px-6 py-4 bg-white border-b border-gray-100">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-medium text-sm shadow-sm">
                                    {{ strtoupper(substr($selectedUser->name, 0, 2)) }}
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $selectedUser->name }}</h3>
                                    <p class="text-sm text-gray-600 flex items-center">
                                        <span class="w-2 h-2 bg-green-400 rounded-full mr-2"></span>
                                        Đang hoạt động
                                    </p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <button class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                        </svg>
                                    </button>
                                    <button class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Messages Area -->
                        <div class="flex-1 overflow-y-auto p-6 space-y-4 bg-gray-50" id="messages-container">
                            @forelse($messages as $message)
                                <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                                    <div class="max-w-xs lg:max-w-md">
                                        <div class="flex items-end space-x-2 {{ $message->sender_id === auth()->id() ? 'flex-row-reverse space-x-reverse' : '' }}">
                                            @if($message->sender_id !== auth()->id())
                                                <div class="w-7 h-7 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-medium text-xs shadow-sm">
                                                    {{ strtoupper(substr($message->sender->name, 0, 2)) }}
                                                </div>
                                            @endif
                                            <div class="px-4 py-2.5 rounded-2xl shadow-sm {{ $message->sender_id === auth()->id() ? 'bg-blue-500 text-white' : 'bg-white text-gray-900 border border-gray-100' }}">
                                                <p class="text-sm leading-relaxed">{{ $message->message }}</p>
                                            </div>
                                        </div>
                                        <div class="mt-1 {{ $message->sender_id === auth()->id() ? 'text-right' : 'text-left' }}">
                                            <p class="text-xs text-gray-400">{{ $message->created_at->format('H:i') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-gray-500 py-12">
                                    <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="h-8 w-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">Chưa có tin nhắn nào</h3>
                                    <p class="text-sm text-gray-600">Bắt đầu cuộc trò chuyện ngay bây giờ!</p>
                                </div>
                            @endforelse
                        </div>

                        <!-- Message Input -->
                        <div class="px-6 py-4 bg-white border-t border-gray-100">
                            <div class="flex items-end space-x-3">
                                <div class="flex-1">
                                    <textarea 
                                        wire:model="message"
                                        wire:keydown.enter.prevent="sendMessage"
                                        rows="1"
                                        placeholder="Nhập tin nhắn của bạn..." 
                                        class="w-full px-4 py-3 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none transition-all duration-200"
                                        style="min-height: 44px; max-height: 120px;"
                                    ></textarea>
                                </div>
                                <button 
                                    wire:click="sendMessage"
                                    class="px-4 py-3 bg-blue-500 text-white rounded-xl hover:bg-blue-600 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 flex items-center space-x-2 shadow-sm hover:shadow-md disabled:opacity-50 disabled:cursor-not-allowed"
                                    {{ empty($message) ? 'disabled' : '' }}
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                    </svg>
                                    <span class="text-sm font-medium">Gửi</span>
                                </button>
                            </div>
                        </div>
                    @else
                        <!-- Welcome State -->
                        <div class="flex-1 flex items-center justify-center bg-gradient-to-br from-gray-50 to-blue-50">
                            <div class="text-center max-w-md">
                                <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg">
                                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-900 mb-3">Chào mừng đến với Chat</h3>
                                <p class="text-gray-600 leading-relaxed">Chọn một người dùng từ danh sách bên trái để bắt đầu trò chuyện. Bạn có thể tìm kiếm đồng nghiệp và gửi tin nhắn ngay lập tức.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Custom scrollbar styling */
        .overflow-y-auto::-webkit-scrollbar {
            width: 4px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 2px;
        }
        
        .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Auto-resize textarea */
        textarea {
            overflow-y: hidden;
        }

        .user-item {
            background-color: white;
        }

        .user-item:hover {
            background-color: oldlace;
        }

        .user-item.active {
            background-color: aliceblue;
            border-bottom: 1px solid rgb(226, 226, 226);
        }
    </style>

    <script>
        // Auto-resize textarea
        document.addEventListener('livewire:updated', function () {
            const textarea = document.querySelector('textarea');
            if (textarea) {
                textarea.style.height = 'auto';
                textarea.style.height = Math.min(textarea.scrollHeight, 120) + 'px';
            }
        });

        // Auto-scroll to bottom when new messages arrive
        document.addEventListener('livewire:updated', function () {
            const container = document.getElementById('messages-container');
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        });

        // Auto-scroll on initial load
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('messages-container');
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        });
    </script>
</div>