@props(['conversation'])
<form id="chat-form" method="POST" action="{{ route('chat.message.store', $conversation) }}" enctype="multipart/form-data" class="chat-compose">
    @csrf
    <label class="chat-attach" title="Lampirkan berkas"><span class="icon-btn"><x-icon name="paperclip" /></span><input type="file" name="attachments[]" multiple onchange="this.parentElement.classList.toggle('has-file', this.files.length > 0)"></label>
    <textarea name="body" rows="1" placeholder="Tulis pesan…" class="textarea" style="min-height:2.6rem" onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();this.form.requestSubmit();}"></textarea>
    <button class="btn btn-primary" data-no-loading><x-icon name="send" /> Kirim</button>
</form>
