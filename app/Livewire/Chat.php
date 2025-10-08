<?php

namespace App\Livewire;

use App\Models\ChatMessage;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Events\MessageSent;
use App\Models\User;

class Chat extends Component
{
    use WithFileUploads;

    public $newMessage;
    public $newImages = [];
    public $users;
    public $selectedUser;
    public $messages;
    public $loginId;

    public function mount()
    {
        $this->users = User::where('id', '!=', Auth::id())->latest()->get();
        $this->selectedUser = $this->users->first() ?? null;
        $this->loginId = Auth::id();

        if ($this->selectedUser) {
            $this->loadMessages();
        }
    }

    public function loadMessages()
    {
        if (!$this->selectedUser) return;

        $this->messages = ChatMessage::query()
            ->where(function ($q) {
                $q->where('sender_id', Auth::id())
                    ->where('receiver_id', $this->selectedUser->id);
            })
            ->orWhere(function ($q) {
                $q->where('sender_id', $this->selectedUser->id)
                    ->where('receiver_id', Auth::id());
            })
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function selectUser($id)
    {
        $this->selectedUser = \App\Models\User::find($id);
        $this->loadMessages();
    }

    public function removeImage($index)
    {
        unset($this->newImages[$index]);
        $this->newImages = array_values($this->newImages);
    }

    public function submit()
    {
        if (!$this->newMessage && empty($this->newImages)) return;
        if (!$this->selectedUser) return;

        // Create message
        $message = ChatMessage::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => $this->selectedUser->id,
            'message'     => $this->newMessage ?? '',
        ]);

        // Save images if any
        if (!empty($this->newImages)) {
            $imagePaths = [];
            foreach ($this->newImages as $image) {
                $imagePaths[] = $image->store('images', 'public');
            }
            $message->images = $imagePaths;
            $message->save();
        }

        $this->newMessage = '';
        $this->newImages = [];

        $this->messages->push($message);

        broadcast(new MessageSent($message));
    }

    public function getListeners()
    {
        return [
            "echo-private:chat.{$this->loginId},MessageSent" => 'newChatMessageNotification',
        ];
    }


    public function newChatMessageNotification($messageData)
    {
        // Only push if the current chat is with sender
        if (isset($this->selectedUser) && $messageData['sender_id'] == $this->selectedUser->id) {
            $message = ChatMessage::find($messageData['id']);
            if ($message) {
                $this->messages->push($message);
            }
        }
    }

    public function render()
    {
        return view('livewire.chat');
    }
}
