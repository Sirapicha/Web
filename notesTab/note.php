<style>
    .noteDisplay {
        width: 740px;
        height: 200px;
        overflow: auto;
    }

    .newNoteTextInput {
        background: white;
        width: 640px;
        height: 100px;
        float: left;

        margin-bottom: 10px;
        border-top-right-radius: 5px;
        border-top-left-radius: 5px;
        border-bottom-right-radius: 5px;
        border-bottom-left-radius: 5px;
    }

    .newNoteTitle {
        width: 600px;
        font-size: 15px;
        background-color: white;
        border: none;
        border-bottom: 2px solid #ccc;
        cursor: text;

        padding: 10px;
        margin-left: 10px;
    }

    .newNoteContent {
        resize: none;
        display: block;
        overflow: auto;

        width: 600px; 
        height: 42px;
        font-size: 15px;
        border: none;
        background-color: white;
        cursor: text;

        padding: 10px;
        margin-left: 10px;
    }

    .newNoteTitle:focus, .newNoteContent:focus, .editNoteTitle:focus, .editNoteContent:focus {
        outline: none !important;
    }

    /* All note titles container */
    .noteTitle {
        border: 1px solid #ccc;
        background-color: white;
        font: black;
        font-size: 15px;
        padding: 5px;
        padding-left: 8px;
        cursor: pointer;
    }

    .noteTitle:hover {
        background-color: #C0C0C0;
    }

    /* Selected note title */
    .editNoteTitle {
        width: 725px;
        background: #C0C0C0;
        border: none;
        resize: none;
        font-size: 15px;
        padding: 5px;
        padding-left: 15px;
        cursor: text;
    }

    .editNoteContent {
        width: 720px;
        height: 136px;
        background: #E5E4E2;
        border: none;
        resize: none;
        overflow: auto;
        font-size: 15px;
        padding: 10px;
        cursor: text;
    }

    .noteContent {
        width: 740px;
        height: 200px;
        overflow: hidden;
    }
</style>

<div id="noteNav" class="navContent" style="display:none;">
    <h1 style="font-size:25px; margin-top:30px;"><?php echo $login['username']; ?>'s Notes</h1>

    <!-- Textarea to add new note -->
    <div>
        <div class="newNoteTextInput">
            <input type="text" id="newNoteTitle" class="newNoteTitle" placeholder="Title">
            <textarea id="newNoteContent" class="newNoteContent" placeholder="Write something here..."></textarea>
        </div>
        <button onclick="newNote()" style="float:right; margin-right:80px; margin-top:80px; cursor:pointer;">Post</button>
    </div>

    <div id="noteDisplay" class="noteDisplay">
        <div id="noteDisplayLoad">
            <?php
                // Display note titles in reverse order: newer note on top
                $stmt = $conn->prepare("SELECT id, title, content FROM note WHERE userId = ? ORDER BY id DESC");
                $stmt->bind_param("i", $_SESSION['userId']);
                $stmt->execute();
                $result = $stmt->get_result();
                
                while ($notes = mysqli_fetch_assoc($result)) {
            ?>
                    <div id="noteTitle<?php echo $notes['id'] ?>" onclick="noteContentDisplay(<?php echo $notes['id'] ?>)" class="noteTitle">
                        <?php echo $notes['title'] ?>
                    </div>

                    <div id="noteContent<?php echo $notes['id'] ?>" class="noteContent" style="display:none;">
                        <!-- 'Back' and 'Delete' button -->
                        <button style="font-size:14px; background-color:black; color:white; border:none; border-radius:2px; cursor:pointer; margin-bottom:3px;" class="material-symbols-outlined"
                                onclick="noteTitleDisplay()">chevron_left</button>
                        <button style="font-size:14px; background-color:black; color:white; border:none; border-radius:2px; cursor:pointer; margin-bottom:3px;" class="material-symbols-outlined" 
                                onclick="deleteNote(<?php echo $notes['id']; ?>)">delete</button>
                        
                        <!-- Editable note's title container -->
                        <input type="text" id="editNoteTitle<?php echo $notes['id']; ?>" class="editNoteTitle" onchange="editContentFunc(<?php echo $notes['id']; ?>)" value="<?php echo $notes['title']; ?>">

                        <!-- Editable note's content container -->
                        <textarea id="editNoteContent<?php echo $notes['id']; ?>" class="editNoteContent" onchange="editContentFunc(<?php echo $notes['id']; ?>)"><?php echo $notes['content']; ?></textarea>
                    </div>
            <?php 
                }
            ?>
        </div>
    </div>
</div>

<script>
    function noteContentDisplay(id) {
        var i, notesNone;

        notesNone = document.getElementsByClassName("noteTitle");
        for (i = 0; i < notesNone.length; i++) {
            notesNone[i].style.display = "none";
        }

        // Display note content from the selected title
        document.getElementById('noteContent'+id).style.display = "block";
    }

    function noteTitleDisplay() {
        var i, noteTitle, noteContent;

        // Display note title lists
        noteTitle = document.getElementsByClassName("noteTitle");
        for (i = 0; i < noteTitle.length; i++) {
            noteTitle[i].style.display = "block";
        }

        // Un-displaying note content
        noteContent = document.getElementsByClassName("noteContent");
        for (i = 0; i < noteContent.length; i++) {
            noteContent[i].style.display = "none";
        }
    }

    function deleteNote(id) {
        $('#noteDisplay').load('./notesTab/noteProcess.php', {type:1, val:id});
    }

    function editContentFunc(id) {
        var t = $('#editNoteTitle'+id).val();
        var c = $('#editNoteContent'+id).val();
        $('#noteDisplay').load('./notesTab/noteProcess.php', {type:2, val1:id, val2:t, val3:c});
    }

    function newNote() {
        var t = document.getElementById("newNoteTitle").value;
        var c = document.getElementById("newNoteContent").value;

        // Clear values from new note container
        document.getElementById('newNoteTitle').value = "";
        document.getElementById('newNoteContent').value = "";

        $('#noteDisplay').load('./notesTab/newNote.php', {val1:t, val2:c});
    }

    /* Increment textarea on each endline
    $('#newNoteContent').on('input', function () {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });
    */
</script>