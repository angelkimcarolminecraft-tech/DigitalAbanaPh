<?php
// admin/messages.php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_email'])) {
    echo "<script>window.open('login.php','_self')</script>";
    exit;
}
include("includes/db.php"); // assumes $con (mysqli)
$admin_id = isset($_SESSION['admin_id']) ? intval($_SESSION['admin_id']) : 0;
?>
<!-- Messages UI (integrated) -->
<style>
/* Colors based on your screenshot: purple accent, soft backgrounds */
.chat-wrap { display:flex; gap:18px; height:78vh; background:transparent; }
.chat-sidebar {
  width:300px; min-width:240px; max-width:340px;
  background: #fbfbff; border:1px solid #eee; border-radius:12px; overflow:hidden;
  display:flex; flex-direction:column;
}
.chat-main {
  flex:1; background:#fff; border:1px solid #eee; border-radius:12px; display:flex; flex-direction:column; overflow:hidden;
}
.sidebar-header { padding:14px 16px; border-bottom:1px solid #eee; display:flex; gap:8px; align-items:center; }
.search-input { width:100%; padding:8px 12px; border-radius:999px; border:1px solid #ececec; background:#f6f7fb; outline:none; }
.conv-list { overflow-y:auto; flex:1; padding:6px; }
.conv-item { display:flex; gap:12px; padding:10px 12px; align-items:center; border-radius:10px; cursor:pointer; }
.conv-item:hover { background:#f2f4ff; }
.conv-item.active { background:#eef2ff; border-left:4px solid #4f46e5; }
.conv-avatar { width:44px; height:44px; border-radius:50%; object-fit:cover; }
.conv-meta { flex:1; }
.conv-name { font-weight:600; font-size:14px; color:#222; }
.conv-preview { font-size:12px; color:#6b6f76; margin-top:4px; white-space:nowrap; text-overflow:ellipsis; overflow:hidden; max-width:160px;}
.conv-time { font-size:11px; color:#9aa0a6; }

.chat-header { padding:12px 18px; border-bottom:1px solid #f0f0f3; display:flex; align-items:center; justify-content:space-between; }
.chat-body { flex:1; padding:18px; background: linear-gradient(180deg,#fbfbff,#fafcff); overflow:auto; }
.msg { display:inline-block; padding:10px 14px; border-radius:14px; margin-bottom:10px; max-width:66%; box-shadow:0 2px 6px rgba(0,0,0,0.04); word-wrap:break-word; }
.msg .meta { font-size:11px; color:#7a7f86; margin-bottom:6px; }
.msg.customer { background:#ffffff; color:#222; border-top-left-radius:6px; }
.msg.admin { background:#4f46e5; color:#fff; margin-left:auto; border-top-right-radius:6px; }
.msg .attachment { margin-top:8px; display:block; font-size:13px; color:#0b5cff; text-decoration:underline; }
.chat-composer { display:flex; align-items:center; gap:10px; padding:12px 14px; border-top:1px solid #f0f0f3; background:#fff; }
.composer-input { flex:1; display:flex; align-items:center; gap:8px; padding:8px; background:#f3f5ff; border-radius:12px; }
.composer-input textarea { width:100%; border:none; background:transparent; outline:none; resize:none; padding:8px; font-size:14px; color:#222; }
.icon-btn { background:transparent; border:none; font-size:18px; cursor:pointer; color:#565b62; }
.send-btn { background:#4f46e5; color:#fff; border:none; padding:10px 14px; border-radius:10px; cursor:pointer; }
.toggle-sidebar { display:none; } /* toggled visible on small screens via JS */
@media(max-width:900px){
  .chat-wrap { flex-direction:column; height:calc(100vh - 140px); }
  .chat-sidebar { width:100%; max-height:220px; display:block; }
  .toggle-sidebar { display:inline-block; }
}
</style>

<div class="row" style="margin:0;">
  <div class="col-lg-12">
    <h3 style="margin-bottom:12px;">Messages</h3>
  </div>
</div>

<div class="chat-wrap">
  <!-- sidebar -->
  <div class="chat-sidebar" id="chatSidebar">
    <div class="sidebar-header">
      <input id="convSearch" class="search-input" placeholder="Search conversations..." />
      <button id="collapseBtn" class="icon-btn toggle-sidebar" title="Toggle list">☰</button>
    </div>
    <div class="conv-list" id="convList">
      <!-- populated by JS -->
      <div style="padding:18px;color:#777;font-size:14px;">Loading conversations...</div>
    </div>
  </div>

  <!-- main chat -->
  <div class="chat-main">
    <div class="chat-header">
      <div style="display:flex;align-items:center;gap:12px;">
        <img id="activeAvatar" src="https://via.placeholder.com/44" class="conv-avatar" alt="">
        <div>
          <div id="activeName" style="font-weight:700;color:#1f2430;">Select a conversation</div>
          <div id="activeStatus" style="font-size:12px;color:#7b8086;">—</div>
        </div>
      </div>
      <div>
        <button id="refreshBtn" class="icon-btn" title="Refresh">⟳</button>
      </div>
    </div>

    <div class="chat-body" id="chatBody">
      <div style="color:#888;text-align:center;margin-top:40px;">No conversation selected — choose one from the left.</div>
    </div>

    <div class="chat-composer">
      <div class="composer-input">
        <button id="emojiBtn" class="icon-btn" title="Emoji">😊</button>
        <textarea id="messageText" rows="1" placeholder="Type a message..."></textarea>
        <label for="fileInput" style="margin:0;"><button class="icon-btn" title="Attach file">📎</button></label>
        <input type="file" id="fileInput" style="display:none;" />
      </div>
      <button id="sendBtn" class="send-btn">Send</button>
    </div>
  </div>
</div>

<script>
// -----------------------
// Client-side logic
// -----------------------
let activeConversation = null;
let activeRecipientId = null; // customer id
let pollTimer = null;
const POLL_MS = 2000;

function escapeHtml(s){ return (s||'').replace(/[&<>"'\/]/g, c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;','/':'&#x2F;'})[c]); }
function linkify(text){
  if(!text) return '';
  return text.replace(/(https?:\/\/[^\s]+)/g, '<a href="$1" target="_blank">$1</a>');
}

function renderConversations(items){
  const list = document.getElementById('convList');
  list.innerHTML = '';
  if(items.length === 0){
    list.innerHTML = '<div style="padding:18px;color:#777;font-size:14px;">No conversations yet.</div>';
    return;
  }
  items.forEach(it=>{
    const div = document.createElement('div');
    div.className = 'conv-item' + (it.conversation_id === activeConversation ? ' active' : '');
    div.dataset.conversation = it.conversation_id;
    div.dataset.customerId = it.customer_id || 0;
    div.innerHTML = `
      <img src="${it.avatar || 'https://via.placeholder.com/44'}" class="conv-avatar" />
      <div class="conv-meta">
        <div class="conv-name">${escapeHtml(it.display_name || it.conversation_id)}</div>
        <div style="display:flex;justify-content:space-between;align-items:center;">
          <div class="conv-preview">${escapeHtml(it.preview || '')}</div>
          <div class="conv-time">${it.last_at || ''}</div>
        </div>
      </div>
    `;
    div.onclick = ()=> openConversation(it.conversation_id, it.customer_id, it.display_name, it.avatar);
    list.appendChild(div);
  });
}

function openConversation(convId, customerId, displayName, avatar){
  activeConversation = convId;
  activeRecipientId = customerId || 0;
  document.getElementById('activeName').innerText = displayName || convId;
  document.getElementById('activeAvatar').src = avatar || 'https://via.placeholder.com/44';
  document.getElementById('activeStatus').innerText = 'Active';
  fetchMessagesNow();
  // mark read
  fetch('ajax/mark_read.php', {
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:'conversation_id=' + encodeURIComponent(convId)
  });
}

function fetchConversations(){
  fetch('ajax/fetch_conversations.php')
    .then(r=>r.json())
    .then(renderConversations)
    .catch(e=> console.error(e));
}

function fetchMessagesNow(){
  if(!activeConversation) return;
  fetch('ajax/fetch_messages.php?conversation_id=' + encodeURIComponent(activeConversation))
    .then(r=>r.json())
    .then(data=>{
      const body = document.getElementById('chatBody');
      body.innerHTML = '';
      data.forEach(m=>{
        const d = document.createElement('div');
        d.className = 'msg ' + (m.sender_type === 'admin' ? 'admin' : 'customer');
        const meta = `<div class="meta">${m.sender_type} • ${m.created_at}</div>`;
        let content = escapeHtml(m.body || '');
        content = linkify(content);
        d.innerHTML = meta + content + (m.attachment ? `<a class="attachment" href="${escapeHtml(m.attachment)}" target="_blank">📎 ${escapeHtml(m.attachment_name || m.attachment.split('/').pop())}</a>` : '');
        body.appendChild(d);
      });
      body.scrollTop = body.scrollHeight;
    })
    .catch(e=> console.error(e));
}

function sendMessage(){
  if(!activeConversation){ alert('Select a conversation first'); return; }
  const text = document.getElementById('messageText').value.trim();
  const fileInput = document.getElementById('fileInput');
  if(!text && fileInput.files.length === 0){ return; }
  const fd = new FormData();
  fd.append('conversation_id', activeConversation);
  fd.append('recipient_id', activeRecipientId || 0);
  fd.append('body', text);
  if(fileInput.files.length > 0) fd.append('file', fileInput.files[0]);

  fetch('ajax/send_message.php', { method:'POST', body: fd })
    .then(r=>r.json())
    .then(res=>{
      if(res.success){
        document.getElementById('messageText').value = '';
        document.getElementById('fileInput').value = '';
        fetchConversations();
        fetchMessagesNow();
      } else {
        alert('Send failed: ' + (res.error || 'unknown'));
      }
    }).catch(e=> { console.error(e); alert('Send error'); });
}

// events
document.getElementById('sendBtn').addEventListener('click', sendMessage);
document.getElementById('refreshBtn').addEventListener('click', ()=> { fetchConversations(); fetchMessagesNow(); });
document.getElementById('convSearch').addEventListener('input', function(){
  const q = this.value.trim().toLowerCase();
  Array.from(document.querySelectorAll('.conv-item')).forEach(node=>{
    const name = node.querySelector('.conv-name').innerText.toLowerCase();
    node.style.display = name.includes(q) ? 'flex' : 'none';
  });
});

// sidebar collapse on small screens
document.getElementById('collapseBtn').addEventListener('click', ()=>{
  const el = document.getElementById('chatSidebar');
  if(el.style.display === 'none') el.style.display = 'flex';
  else el.style.display = 'none';
});

// polling
fetchConversations();
pollTimer = setInterval(()=> {
  fetchConversations();
  if(activeConversation) fetchMessagesNow();
}, POLL_MS);
</script>
