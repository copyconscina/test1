<!-- ADD TASK PANEL -->
<div class="overlay hidden" id="overlay"></div>

<div class="glass-modal hidden" id="addPanel">
  <h2 style="margin-bottom:14px;">Add New Task</h2>

  <form method="POST" action="/organize-app-ocean-blue/src/controllers/TaskController.php"
        enctype="multipart/form-data">

    <label>Title</label>
    <input type="text" name="title" class="input-field" required>

    <label>Description</label>
    <textarea name="description" class="input-field" style="height:100px"></textarea>

    <label>Deadline</label>
    <input type="date" name="deadline" class="input-field">

    <label>Progress <small>(0 - 100%)</small></label>
    <input type="range" name="progress" min="0" max="100" value="0"
           oninput="document.getElementById('pgVal').innerText=this.value + '%'" />
    <div id="pgVal" style="margin-bottom:12px;color:#ccc">0%</div>

    <label>Attachment (optional)</label>
    <input type="file" name="file" class="input-field">

    <button class="btn-primary" name="save_task" type="submit">Save Task</button>
    <button type="button" class="btn-danger" id="closeAdd" style="margin-top:8px;">Close</button>
  </form>
</div>
