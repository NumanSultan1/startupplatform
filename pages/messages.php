<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../includes/functions.php'; // DB connection & helpers first (no output)

$userId = $_SESSION['user_id'];

// Handle sending message BEFORE layout output to allow headers/redirection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message']) && isset($_POST['receiver_id'])) {
    $receiverId = intval($_POST['receiver_id']);
    $messageText = trim($_POST['message']);
    
    if (!empty($messageText) && $receiverId > 0) {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $userId, $receiverId, $messageText);
        $stmt->execute();
        $stmt->close();
        
        // Redirect to avoid form resubmission
        header("Location: messages.php?chat_with=" . $receiverId);
        exit();
    }
}

$pageTitle = "Collaborator - Messages";
$activePage = "messages";
include '../includes/header.php';
include '../includes/navbar.php';

// Get all users in the system to start a conversation with
$usersQuery = $conn->prepare("SELECT id, name, role, avatar FROM users WHERE id != ?");
$usersQuery->bind_param("i", $userId);
$usersQuery->execute();
$allUsers = $usersQuery->get_result()->fetch_all(MYSQLI_ASSOC);
$usersQuery->close();

// Determine active chat partner
$chatWithId = isset($_GET['chat_with']) ? intval($_GET['chat_with']) : 0;
$activeChatUser = null;
$chatMessages = [];

if ($chatWithId > 0) {
    // Verify chat partner exists
    foreach ($allUsers as $u) {
        if ($u['id'] === $chatWithId) {
            $activeChatUser = $u;
            break;
        }
    }
    
    if ($activeChatUser) {
        // Fetch conversation messages
        $msgQuery = $conn->prepare("
            SELECT * FROM messages 
            WHERE (sender_id = ? AND receiver_id = ?) 
               OR (sender_id = ? AND receiver_id = ?) 
            ORDER BY created_at ASC
        ");
        $msgQuery->bind_param("iiii", $userId, $chatWithId, $chatWithId, $userId);
        $msgQuery->execute();
        $chatMessages = $msgQuery->get_result()->fetch_all(MYSQLI_ASSOC);
        $msgQuery->close();
        
        // Mark received messages as read
        $updateQuery = $conn->prepare("UPDATE messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ?");
        $updateQuery->bind_param("ii", $chatWithId, $userId);
        $updateQuery->execute();
        $updateQuery->close();
    }
}
?>

<main class="page page-overlay pt-24 pb-32">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 h-[calc(100vh-200px)] min-h-[500px]">
        
        <!-- Conversations List (Sidebar) -->
        <div class="glass flex flex-col h-full rounded-2xl overflow-hidden border border-[rgba(70,69,85,0.2)]">
            <div class="p-4 border-b border-[rgba(70,69,85,0.2)] bg-[rgba(14,13,22,0.3)]">
                <h2 class="font-bold tracking-tight text-on-surface">Conversations</h2>
            </div>
            
            <div class="flex-1 overflow-y-auto p-3 space-y-2 no-scrollbar">
                <?php if (!empty($allUsers)): ?>
                    <?php foreach ($allUsers as $u): ?>
                        <a href="messages.php?chat_with=<?= $u['id'] ?>" 
                           class="flex items-center gap-3 p-3 rounded-xl transition-all <?= ($chatWithId === $u['id']) ? 'bg-[var(--clr-primary-container)] text-white glow-sm' : 'hover:bg-[rgba(255,255,255,0.05)]' ?>">
                            <div class="w-10 h-10 rounded-full overflow-hidden border border-[var(--clr-outline-variant)] flex-shrink-0">
                                <img src="<?= get_avatar_url($u['avatar'], $baseUrl) ?: 'https://i.pravatar.cc/100?u=' . $u['id'] ?>" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="font-bold text-sm truncate"><?= htmlspecialchars($u['name']) ?></div>
                                <div class="text-[10px] opacity-65 truncate"><?= htmlspecialchars($u['role']) ?></div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="p-8 text-center text-xs opacity-40">No other users found.</div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Chat Area -->
        <div class="md:col-span-2 glass flex flex-col h-full rounded-2xl overflow-hidden border border-[rgba(70,69,85,0.2)]">
            <?php if ($activeChatUser): ?>
                <!-- Active Chat Header -->
                <div class="p-4 border-b border-[rgba(70,69,85,0.2)] bg-[rgba(14,13,22,0.3)] flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full overflow-hidden border border-[var(--clr-outline-variant)]">
                        <img src="<?= get_avatar_url($activeChatUser['avatar'], $baseUrl) ?: 'https://i.pravatar.cc/100?u=' . $activeChatUser['id'] ?>" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h3 class="font-bold text-sm leading-tight text-on-surface"><?= htmlspecialchars($activeChatUser['name']) ?></h3>
                        <p class="text-[10px] text-[var(--clr-primary)] font-bold tracking-wider uppercase"><?= htmlspecialchars($activeChatUser['role']) ?></p>
                    </div>
                </div>
                
                <!-- Messages Box -->
                <div class="flex-1 overflow-y-auto p-4 space-y-3 no-scrollbar" id="messages-box">
                    <?php if (!empty($chatMessages)): ?>
                        <?php foreach ($chatMessages as $msg): ?>
                            <?php $isMe = ($msg['sender_id'] === $userId); ?>
                            <div class="flex <?= $isMe ? 'justify-end' : 'justify-start' ?>">
                                <div class="max-w-[70%] p-3 rounded-2xl text-sm <?= $isMe ? 'bg-[var(--clr-primary-container)] text-white rounded-tr-none glow-sm' : 'bg-[var(--clr-surface-container-high)] text-on-surface rounded-tl-none border border-[rgba(70,69,85,0.1)]' ?>">
                                    <p class="leading-relaxed break-words"><?= htmlspecialchars($msg['message']) ?></p>
                                    <span class="block text-[8px] text-right mt-1 opacity-50"><?= date('h:i A', strtotime($msg['created_at'])) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="h-full flex flex-col items-center justify-center opacity-40 text-center space-y-2">
                            <span class="material-symbols-outlined text-4xl">chat</span>
                            <p class="text-xs">No messages yet. Send a message to start the conversation!</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Input Box -->
                <form class="p-4 border-t border-[rgba(70,69,85,0.2)] bg-[rgba(14,13,22,0.3)] flex gap-3" method="POST" action="messages.php">
                    <input type="hidden" name="receiver_id" value="<?= $activeChatUser['id'] ?>"/>
                    <input type="text" name="message" class="input-field !pl-4 flex-1" placeholder="Type a message..." required autocomplete="off"/>
                    <button type="submit" class="btn btn-primary !w-12 !h-12 p-0 flex items-center justify-center glow-sm">
                        <span class="material-symbols-outlined">send</span>
                    </button>
                </form>
            <?php else: ?>
                <!-- No active chat placeholder -->
                <div class="flex-1 flex flex-col items-center justify-center opacity-30 text-center p-8 space-y-3">
                    <span class="material-symbols-outlined text-6xl">forum</span>
                    <h3 class="font-bold">Select a Conversation</h3>
                    <p class="text-xs max-w-xs mx-auto">Choose a member from the sidebar list to start chatting and collaborating on startups.</p>
                </div>
            <?php endif; ?>
        </div>
        
    </div>
</main>

<script>
// Auto-scroll chat box to bottom
const box = document.getElementById('messages-box');
if (box) {
    box.scrollTop = box.scrollHeight;
}
</script>

<?php include '../includes/footer.php'; ?>
