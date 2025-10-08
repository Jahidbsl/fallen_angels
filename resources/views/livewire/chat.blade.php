<div class="h-screen flex">

    <!-- ===== Left Sidebar ===== -->
    <div class="hidden md:flex w-1/4 bg-white border-r border-gray-200 flex-col">
        <!-- Sidebar Header -->
        <div class="p-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Chats</h2>
        </div>

        <!-- Search Bar -->
        <div class="p-4">
            <input type="text" placeholder="Search users..."
                class="w-full px-3 py-2 rounded-lg border border-gray-300 focus:outline-none focus:border-blue-500">
        </div>

        <!-- User List -->
        <div class="flex-1 overflow-y-auto">
            <ul class="divide-y divide-gray-200">
                @foreach ($users as $user)
                    @php

                        $lastMessage = \App\Models\ChatMessage::where(function ($q) use ($user) {
                            $q->where('sender_id', auth()->id())->where('receiver_id', $user->id);
                        })
                            ->orWhere(function ($q) use ($user) {
                                $q->where('sender_id', $user->id)->where('receiver_id', auth()->id());
                            })
                            ->latest()
                            ->first();
                    @endphp
                    <li>
                        <button wire:click="selectUser({{ $user->id }})"
                            class="w-full flex items-center p-3 hover:bg-gray-100 focus:outline-none
                            {{ $selectedUser->id === $user->id ? 'bg-blue-100 font-semibold' : '' }}">
                            <div class="relative">
                                <img src="https://ui-avatars.com/api/?name={{ $user->name }}"
                                    class="w-10 h-10 rounded-full border border-gray-300" alt="User Avatar">
                                <span
                                    class="absolute bottom-0 right-0 block w-3 h-3 bg-green-500 border-2 border-white rounded-full"></span>
                            </div>
                            <div class="ml-3 text-left">
                                <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500 italic">{{ $user->email }}</p>

                                @if ($lastMessage)
                                    @if ($lastMessage->images)
                                        <p class="text-xs text-gray-500 italic truncate">
                                            📷 Photo
                                        </p>
                                    @elseif($lastMessage->message)
                                        <p class="text-xs text-gray-500 truncate">
                                            {{ $lastMessage->message }}
                                        </p>
                                    @endif
                                @else
                                    <p class="text-xs text-gray-400 italic">No messages yet</p>
                                @endif
                                @if ($lastMessage)
                                    <span class="text-xs text-gray-400">
                                        {{ $lastMessage->created_at->diffForHumans() }}
                                    </span>
                                @endif

                            </div>
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <!--  Main Chat Section -->
    <div class="flex-1 flex flex-col">

        <!-- Chat Header -->
        <div class="bg-white border-b border-gray-200 px-4 py-3 flex items-center">
            <img src="https://ui-avatars.com/api/?name={{ $selectedUser->name }}"
                class="w-10 h-10 rounded-full border border-gray-300" alt="Chat Avatar">
            <div class="ml-3">
                <h3 class="text-lg font-semibold text-gray-800">{{ $selectedUser->name }}</h3>
                <p class="text-xs text-gray-500 italic">{{ $selectedUser->email }}</p>
                <p class="text-xs text-gray-500">Online</p>
            </div>
        </div>

        <!-- Chat Messages -->
        <div class="flex-1 overflow-y-auto p-4 bg-gray-50 space-y-4" id="messagesContainer">
            @foreach ($messages as $message)
                @php
                    $images = $message->images ?? [];
                @endphp

                @if ($message->sender_id === auth()->id())
                    <!-- Outgoing Message -->
                    <div class="flex justify-end">
                        <div
                            class="max-w-xs md:max-w-md px-4 py-3 bg-blue-600 text-white rounded-2xl rounded-br-none shadow-md space-y-2">
                            @if ($message->message)
                                <p class="text-sm leading-relaxed">{{ $message->message }}</p>
                            @endif

                            @if (!empty($images))
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach ($images as $img)
                                        <div class="relative">
                                            <img src="{{ Storage::url($img) }}" alt="Chat Image"
                                                class="w-full h-32 object-cover rounded-lg shadow hover:scale-105 transition duration-200 cursor-pointer">
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <span class="block text-xs text-blue-100 text-right">
                                {{ $message->created_at->format('h:i A') }}
                            </span>
                        </div>
                    </div>
                @else
                    <!-- Incoming Message -->
                    <div class="flex justify-start">
                        <div
                            class="max-w-xs md:max-w-md px-4 py-3 bg-gray-200 text-gray-800 rounded-2xl rounded-bl-none shadow-md space-y-2">
                            @if ($message->message)
                                <p class="text-sm leading-relaxed">{{ $message->message }}</p>
                            @endif

                            @if (!empty($images))
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach ($images as $img)
                                        <div class="relative">
                                            <img src="{{ Storage::url($img) }}" alt="Chat Image"
                                                class="w-full h-32 object-cover rounded-lg shadow hover:scale-105 transition duration-200 cursor-pointer">
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <span class="block text-xs text-gray-500">
                                {{ $message->created_at->format('h:i A') }}
                            </span>
                        </div>
                    </div>
                @endif
            @endforeach

        </div>




        <!-- Chat Input Section -->
        <form wire:submit.prevent="submit" class="p-4 border-t border-gray-200 bg-white space-y-4">

            <!-- Image Preview Section (Top) -->
            @if ($newImages)
                <div class="flex items-center space-x-3 overflow-x-auto pb-2">
                    @foreach ($newImages as $index => $image)
                        <div class="relative w-20 h-20 rounded-lg overflow-hidden border shadow-sm flex-shrink-0 group">
                            <!-- Image Preview -->
                            <img src="{{ $image->temporaryUrl() }}" alt="Preview"
                                class="object-cover w-full h-full transition-transform duration-200 group-hover:scale-105">

                            <!-- Remove Button -->
                            <button type="button" wire:click="removeImage({{ $index }})"
                                class="absolute top-1 right-1 bg-red-600 text-white text-xs rounded-full px-1.5 py-0.5 shadow hover:bg-red-700">
                                ✕
                            </button>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Chat Input Row -->
            <div class="flex items-center space-x-3">
                <!-- Message Input -->
                <div class="relative flex-1">
                    <input wire:model.defer="newMessage" type="text" placeholder="Type a message..."
                        class="w-full pl-4 pr-12 py-2 border rounded-full focus:outline-none focus:border-blue-500 transition duration-200">

                    <!-- Hidden Image Input -->
                    <input type="file" id="imageInput" class="hidden" wire:model="newImages" accept="image/*"
                        multiple>

                    <!-- Image Upload Button -->
                    <button type="button" onclick="document.getElementById('imageInput').click()"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-600 transition duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd"
                                d="M1.5 6a2.25 2.25 0 0 1 2.25-2.25h16.5A2.25 2.25 0 0 1 22.5 6v12a2.25 2.25 0 0 1-2.25 2.25H3.75A2.25 2.25 0 0 1 1.5 18V6ZM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0 0 21 18v-1.94l-2.69-2.689a1.5 1.5 0 0 0-2.12 0l-.88.879.97.97a.75.75 0 1 1-1.06 1.06l-5.16-5.159a1.5 1.5 0 0 0-2.12 0L3 16.061Zm10.125-7.81a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>

                <!-- Send Button -->
                <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded-full shadow hover:bg-blue-700 transition duration-200">
                    Send
                </button>
            </div>
        </form>



    </div>
</div>
