// Basic frontend JS helpers
function el(id){return document.getElementById(id)}

// Simple confirm for delete
function confirmDelete(){return confirm('Are you sure you want to delete this post?')}

// Typing overlay: types text into an element, then hides the overlay
function typeOverlay(text, targetId = 'typing-overlay', speed = 80, durationAfter = 600, onComplete = null) {
	let overlay = document.getElementById(targetId);
	if (!overlay) return;
	overlay.style.display = 'flex';
	overlay.style.opacity = '1';
	const textEl = document.getElementById('typing-text');
	const caretEl = document.getElementById('typing-caret');
	if (!textEl || !caretEl) return;
	textEl.innerText = '';
	caretEl.style.opacity = '1';
	// blinking caret
	const blink = setInterval(()=>{ caretEl.style.opacity = caretEl.style.opacity==='1' ? '0' : '1'; }, 500);
	let i = 0;
	let t = setInterval(()=>{
		textEl.innerText += text[i++] ?? '';
		if (i >= text.length) {
			clearInterval(t);
			// keep caret blinking for a short while, then fade out
			setTimeout(()=>{
				clearInterval(blink);
				caretEl.style.opacity = '0';
				overlay.style.opacity = '0';
				setTimeout(()=>{ overlay.style.display='none'; if(typeof onComplete === 'function') onComplete(); },300);
			}, durationAfter);
		}
	}, speed);
}

// AJAX library toggle: send JSON to API and update button UI
async function libraryToggle(button, postId) {
	try {
		const res = await fetch('/api/toggle_library.php', {
				method: 'POST', credentials: 'same-origin', headers: {'Content-Type':'application/json'},
				body: JSON.stringify({post_id: postId})
			});
		const j = await res.json();
		if (j.status === 'added') {
			button.innerHTML = '<i class="fa fa-bookmark"></i> In Library';
			button.classList.remove('ghost');
		} else if (j.status === 'removed') {
			button.innerHTML = '<i class="fa-regular fa-bookmark"></i> Save';
			button.classList.add('ghost');
		}
	} catch (e) {
		console.error(e);
	}
}

async function likeToggle(button, postId){
	try{
	const res = await fetch('/api/like.php',{method:'POST',credentials: 'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({post_id:postId})});
		const j = await res.json();
		if (j.likes !== undefined){
			// find sibling likes display
			const likesEl = document.querySelector('[data-likes="'+postId+'"]');
			if (likesEl) likesEl.innerText = j.likes;
			if (j.status === 'added') button.classList.add('active'); else button.classList.remove('active');
		}
	}catch(e){console.error(e)}
}

// Small helper: focus editor when clicking editor area
document.addEventListener('DOMContentLoaded', ()=>{
	const editor = document.getElementById('editor');
	if (editor) editor.addEventListener('click', ()=> editor.focus());
});

// AJAX submit comment form (progressive enhancement)
document.addEventListener('DOMContentLoaded', ()=>{
	const form = document.getElementById('comment-form');
	if (!form) return;
	form.addEventListener('submit', async (e)=>{
		e.preventDefault();
		const btn = form.querySelector('button[type="submit"]');
		const postId = form.querySelector('input[name="post_id"]').value;
		const contentEl = form.querySelector('textarea[name="content"]');
		const content = contentEl.value.trim();
		if (!content) return;
		if (btn) btn.disabled = true;
		try {
			const res = await fetch(form.action, {
				method: 'POST', credentials: 'same-origin', headers: {'Content-Type':'application/json'},
				body: JSON.stringify({post_id: postId, content: content})
			});
			const j = await res.json();
			if (j && j.status === 'ok' && j.comment) {
				// append comment to list
				const list = document.getElementById('comment-list');
				if (list) {
					// remove 'no comments' placeholder
					const placeholder = list.querySelector('.muted'); if (placeholder) placeholder.remove();
						const div = document.createElement('div'); div.className = 'comment'; div.setAttribute('data-id', j.comment.id);
						div.innerHTML = `<div class="comment-meta"><strong>${escapeHtml(j.comment.username)}</strong></div><div class="comment-body">${escapeHtml(j.comment.content).replace(/\n/g,'<br>')}</div>`;
					list.appendChild(div);
					contentEl.value = '';
				}
			} else if (j && j.error) {
				alert('Unable to post comment: '+j.error);
			}
		} catch (err) { console.error(err); alert('Error posting comment'); }
		if (btn) btn.disabled = false;
	});
});

function escapeHtml(s){ if(!s) return ''; return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/\"/g,'&quot;').replace(/'/g,'&#39;'); }
