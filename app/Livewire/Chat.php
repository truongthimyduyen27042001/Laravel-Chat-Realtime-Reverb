<?php

namespace App\Livewire;

use App\Models\ChatMessage;
use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Events\MessageSent;

class Chat extends Component
{
    public $message = '';
    public $selectedUser = null;
    public $users = [];
    public $messages = [];
    public $searchQuery = '';
    public $loginId = '';

    public function mount()
    {
        $this->loadData();
        $this->createSampleData();
    }

    public function loadUsers()
    {
        $this->users = User::where('id', '!=', auth()->id())
            ->when($this->searchQuery, function ($query) {
                $query->where('name', 'like', '%' . $this->searchQuery . '%');
            })
            ->get();
    }

    public function loadData()
    {
        $this->users = User::where('id', '!=', auth()->id())
            ->when($this->searchQuery, function ($query) {
                $query->where('name', 'like', '%' . $this->searchQuery . '%');
            })
            ->get();
        $this->selectedUser = $this->users->first();
        $this->loadMessages();
        $this->loginId = auth()->id();
    }

    public function createSampleData()
    {
        // Create sample users if they don't exist
        $sampleUsers = [
            ['name' => 'Nguyễn Văn An', 'email' => 'an.nguyen@rikkeisoft.com'],
            ['name' => 'Trần Thị Bình', 'email' => 'binh.tran@rikkeisoft.com'],
            ['name' => 'Lê Văn Cường', 'email' => 'cuong.le@rikkeisoft.com'],
            ['name' => 'Phạm Thị Dung', 'email' => 'dung.pham@rikkeisoft.com'],
            ['name' => 'Hoàng Văn Em', 'email' => 'em.hoang@rikkeisoft.com'],
        ];

        foreach ($sampleUsers as $userData) {
            User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => bcrypt('password'),
                ]
            );
        }

        // Create sample messages if they don't exist
        $users = User::where('id', '!=', auth()->id())->take(3)->get();
        foreach ($users as $user) {
            $sampleMessages = [
                ['message' => 'Chào bạn! Bạn có thể giúp tôi với dự án mới không?', 'is_sender' => false],
                ['message' => 'Chào! Tất nhiên rồi, tôi rất sẵn lòng giúp đỡ.', 'is_sender' => true],
                ['message' => 'Cảm ơn bạn nhiều! Tôi cần hỗ trợ về phần authentication.', 'is_sender' => false],
                ['message' => 'Không vấn đề gì! Tôi sẽ hướng dẫn bạn từng bước.', 'is_sender' => true],
                ['message' => 'Tuyệt vời! Khi nào chúng ta có thể bắt đầu?', 'is_sender' => false],
            ];

            foreach ($sampleMessages as $msgData) {
                ChatMessage::firstOrCreate([
                    'sender_id' => $msgData['is_sender'] ? auth()->id() : $user->id,
                    'receive_id' => $msgData['is_sender'] ? $user->id : auth()->id(),
                    'message' => $msgData['message'],
                ]);
            }
        }

        $this->loadUsers();
    }

    public function selectUser($userId)
    {
        $this->selectedUser = User::find($userId);
        $this->loadMessages();
    }

    public function loadMessages()
    {
        if (!$this->selectedUser)
            return;

        $this->messages = ChatMessage::where(function ($query) {
            $query
                ->where('sender_id', auth()->id())
                ->where('receive_id', $this->selectedUser->id);
        })->orWhere(function ($query) {
            $query
                ->where('sender_id', $this->selectedUser->id)
                ->where('receive_id', auth()->id());
        })->orderBy('created_at', 'asc')->get();
    }

    public function sendMessage()
    {
        if (empty($this->message) || !$this->selectedUser)
            return;

        $message = ChatMessage::create([
            'sender_id' => auth()->id(),
            'receive_id' => $this->selectedUser->id,
            'message' => $this->message,
        ]);

        $this->message = '';
        $this->loadMessages();

        broadcast(new MessageSent($message));
    }

    public function getListeners()
    {
        return [
            "echo-private:chat.{$this->loginId},MessageSent" => 'newChatMessageNotification',
        ];
    }

    public function newChatMessageNotification($message)
    {
        if ($message['sender_id'] == $this->selectedUser->id) {
            // $this->loadMessages();
            $messageData = ChatMessage::find($message['id']);
            $this->messages->push($messageData);
        }
    }

    public function updatedSearchQuery()
    {
        $this->loadUsers();
    }

    public function render()
    {
        return view('livewire.chat');
    }
}
