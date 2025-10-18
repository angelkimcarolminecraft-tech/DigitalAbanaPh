<?php
session_start();
include("../includes/db.php"); // ✅ correct path since file is inside /customer/

if (!isset($_SESSION['customer_email'])) {
  echo "<script>window.open('../checkout.php','_self')</script>";
  exit();
}

$customer_email = $_SESSION['customer_email'];
$get_customer = "SELECT * FROM customers WHERE customer_email='$customer_email'";
$run_customer = mysqli_query($con, $get_customer);
$row_customer = mysqli_fetch_array($run_customer);
$customer_id = $row_customer['customer_id'];
?>

<?php include("../includes/header.php"); ?>

<style>
.chat-container {
  max-width: 800px;
  margin: 50px auto;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  display: flex;
  flex-direction: column;
  height: 70vh;
  overflow: hidden;
}
.chat-header {
  background: #222;
  color: #fff;
  padding: 15px 20px;
  font-weight: bold;
}
.chat-body {
  flex: 1;
  padding: 15px;
  overflow-y: auto;
  background: #f8f8f8;
}
.message {
  margin-bottom: 10px;
  display: flex;
}
.message.sent {
  justify-content: flex-end;
}
.bubble {
  padding: 10px 15px;
  border-radius: 20px;
  max-width: 65%;
  line-height: 1.4;
  word-wrap: break-word;
}
.message.received .bubble {
  background: #e5e5e5;
  color: #333;
  border-bottom-left-radius: 5px;
}
.message.sent .bubble {
  background: #0088cc;
  color: #fff;
  border-bottom-right-radius: 5px;
}
.chat-footer {
  border-top: 1px solid #ddd;
  display: flex;
  padding: 10px;
  background: #fff;
}
.chat-footer input {
  flex: 1;
  border: 1px solid #ccc;
  border-radius: 25px;
  padding: 10px 15px;
  outline: none;
}
.chat-footer button {
  border: none;
  background: #0088cc;
  color: #fff;
  padding: 10px 20px;
  border-radius: 25px;
  margin-left: 10px;
  cursor: pointer;
}
</style>

<div class="container">
  <div class="chat-container">
    <div class="chat-header">💬 Messages</div>
    <div class="chat-body" id="chatBody"></div>

    <form class="chat-footer" id="sendForm" method="post">
      <input type="text" name="body" id="messageInput" placeholder="Type your message..." required>
      <button type="submit">Send</button>
    </form>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
const conversation_id = 'user_<?php echo $customer_id; ?>';

function loadMessages() {
  $.getJSON('../customer/fetch_messages.php', { conversation_id }, function(data) {
    const chatBody = $('#chatBody');
    chatBody.empty();
    if (data.length === 0) {
      chatBody.html("<p style='text-align:center;color:#999;margin-top:20px;'>No messages yet.</p>");
      return;
    }
    data.forEach(msg => {
      const cls = msg.sender_type === 'customer' ? 'sent' : 'received';
      chatBody.append(`<div class="message ${cls}"><div class="bubble">${msg.body}</div></div>`);
    });
    chatBody.scrollTop(chatBody[0].scrollHeight);
  });
}

// Initial load + refresh every 5s
loadMessages();
setInterval(loadMessages, 5000);

// Send message
$('#sendForm').on('submit', function(e) {
  e.preventDefault();
  const msg = $('#messageInput').val().trim();
  if (!msg) return;

  $.post('../customer/send_message.php', { conversation_id, body: msg }, function(res) {
    if (res.success) {
      $('#messageInput').val('');
      loadMessages();
    } else {
      alert('Send error: ' + res.error);
    }
  }, 'json');
});
</script>

<?php include("../includes/footer.php"); ?>
