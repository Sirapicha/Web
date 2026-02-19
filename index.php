<?php

session_start();
// Start session and check if user is logged in
if ($_SESSION['userId']) {
    include ("./db/config.php");

    // Header table
    $query = "SELECT img1, img2, img3, img4, statusMsg, emoji FROM header WHERE userId =". $_SESSION['userId'];
    $result = mysqli_query($conn, $query);
    $header = mysqli_fetch_assoc($result);

    // Login table
    $query = "SELECT username FROM login WHERE userId =". $_SESSION['userId'];
    $result = mysqli_query($conn, $query);
    $login = mysqli_fetch_assoc($result);
}
else {
    session_destroy();
    // Redirect user to login page if not logged in
    header("Location: login/login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>
    <title><?php echo $login['username']; ?></title>
    <meta name="viewport" charset="UTF-8" content="width=device-width, initial-scale=1">
    
    <!-- 90's font , VT323 ; 'font-family: 'VT323', monospace;' -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=VT323&display=swap" rel="stylesheet">

    <!-- Symbol -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />

    <!-- Css, JavaScript, jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <!-- <link rel="stylesheet" href="./style.css"> -->
</head>

<style>
    * {
        font-family: 'VT323', monospace;
        color: black;
        cursor: default;
    }

    .alertContainer {
        padding: 15px;
        padding-left: 20px;
        height: 15px;
        background-color: green;
        border-top-right-radius: 3px;
        border-top-left-radius: 3px;
    }

    header {
        background-color: white;
        padding-left: 90px;
    }

    .headerContainer {
        display: flex;
        align-items: center;
        justify-content: left;
    }

    .headerText {
        font-size: 28px;
        text-align: left;
        margin-top: 8px;
        margin-right: 20px;
    }

    .statusBar {
        width: 300px; 
        height: 20px; 
        border: none; 
        font-size: 15px;
    }

    .statusBar:hover, .navEmoji:hover {
        cursor: text;
    }

    .statusBar:focus {
        outline: none !important;
    }

    body {
        background-color: #fff8e5;
        width: 80%;
        padding-right: 9%;
        padding-left: 9%;
        overflow: hidden;
    }

    .verNavBar {
        float: left;
        width: 16%;
        height: 100%;
        padding-top: 25px;
        background: #ffe071;
        position: absolute;
        font-size: 20px;
    }

    .verNavBar button {
        padding-left: 28px;
        text-decoration: none;
        cursor: pointer;
        background: #ffe071;
        border: none;
        font-size: 20px;
    }

    .verNavBar button:hover {
        text-decoration: underline;
    }

    .verNavBar button:active {
        text-shadow: 1px 1px 0px black;
        color: transparent;
    }

    .username button {
        background-color: inherit;
        float: right;
        border: none;
        font-size: 15px;
        margin-top: 3px;
    }

    .username button:hover {
        text-decoration: underline;
        color: blue;
        cursor: pointer;
    }

    .logout button {
        background-color: inherit;
        float: right;
        border: none;
        font-size: 15px;
        text-decoration: underline;
        color: blue;
        margin-top: 3px;
        margin-right: 10px;
    }

    .logout button:hover {
        color: white;
        cursor: pointer;
    }

    .navEmoji {
        width: 200px; 
        height: 20px; 
        border: none; 
        font-size: 12px;
        border-radius: 5px;
    }

    .horNavBar {
        background: #ececec;
        overflow: hidden;
        padding-bottom: 2px;
        width: 82%;
        float: right;
    }

    .seriesNavBtn {
        color: blue; 
        cursor: pointer;
        background-color: inherit;
        border: none;
        font-size: 15px;
        text-decoration: underline;
        padding: 0px;
    }

    .seriesNavBtn:hover {
        color: #008ecb;
    }

    .navContent, .seriesContent, .musicContent {
        float: right;
        width: 78%;
        overflow: hidden;
    }

    /* Make content scrollable */
    .seriesContent, .musicContent {
        margin-top: 5px;
        height: 298px;
        overflow: auto;
    }

    .headerContent::-webkit-scrollbar, .seriesContent::-webkit-scrollbar, .musicContent::-webkit-scrollbar {
        width: 0px;
    }

    .headerContent::-webkit-scrollbar-track, .headerContent::-webkit-scrollbar-thumb
    .seriesContent::-webkit-scrollbar-track, .seriesContent::-webkit-scrollbar-thumb,
    .musicContent::-webkit-scrollbar-track, .musicContent::-webkit-scrollbar-thumb {
        background: none; 
    }

    .newSeries {
        margin-top: 8px;
        background: #ff9eb5; 
        padding: 15px;
        padding-bottom: 12px;
        width: 93%;
        font-size: 15px;
    }

    .newSeriesForm {
        margin-bottom: 8px;
    }

    .newSeriesLabel {
        display: inline-block;
        width: 120px;
    }

    .newSeriesTitle, .newSeriesYear, .newMusicInput {
        width: 150px;
        height: 22px;
        border-color: #000000;
        border-width: 1px;
        padding-left: 4px;
        cursor: text;
    }

    .newSeriesDropdown {
        width: 157px;
        height: 23px;
        border-color: #000000;
        border-width: 1px;
        cursor: pointer;
    }

    .newSeriesTextarea {
        width: 275px;
        border-color: #000000;
        border-width: 1px;
        resize: none;
        padding: 4px;
        margin-top: 3px;
        cursor: text;
    }

    .newSeriesTitle:focus, .newSeriesYear:focus, .newSeriesDropdown:focus, .newSeriesTextarea:focus, .newMusicInput:focus {
        outline: none !important;
    }

    .newSeriesYear::-webkit-outer-spin-button, .newSeriesYear::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .posterContainer {
        position: relative;
        width: 160px; 
        height: 211px; 
        float: left;
        margin-right: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        background-color: white;
        cursor: pointer;
    }

    .posterMusicContainer {
        position: relative;
        width: 125px; 
        height: 125px; 
        float: left;
        margin-right: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        background-color: white;
        cursor: pointer;
    }

    .drop-zone--over, .drop-zone--overMusic {
        border-style: solid;
    }

    .drop-zone__input, .drop-zone__inputMusic {
        display: none;
    }

    .drop-zone__thumb, .drop-zone__thumbMusic {
        width: 100%;
        height: 100%;
        overflow: hidden;
        background-color: #cccccc;
        background-size: cover;
        position: relative;
    }

    .seriesContainer {
        position: relative;
        width: 125px;
        height: 176px;
        float: left;
        padding-right: 6px;
        padding-bottom: 6px;
    }

    .mContainer {
        position: relative;
        width: 125px;
        height: 160px;
        float: left;
        padding-right: 15px;
        padding-bottom: 8px;
    }

    .musicContainer {
        position: relative;
        width: 125px;
        height: 125px;
        float: left;
        border-radius: 50%;
        background-color: black;
        margin-bottom: 7px;
    }

    .addMusicContainer {
        position: relative;
        width: 125px;
        height: 125px;
        float: left;
        padding-right: 15px;
        padding-bottom: 6px;
        border-radius: 50%;
        border: none;
        cursor: pointer;
        background: #d7dbdd;
    }

    .seriesPoster {
        opacity: 1;
        display: block;
        transition: .3s ease;
        backface-visibility: hidden;
        border-radius: 10px;
    }

    .musicPoster {
        opacity: 1;
        display: block;
        transition: .3s ease;
        backface-visibility: hidden;
        border-radius: 50%;
    }

    .middle {
        transition: .3s ease;
        opacity: 0;
        position: absolute;
        top: 50%;
        left: 46%;
        width: 75%;
        height: 80%;
        transform: translate(-50%, -50%);
        -ms-transform: translate(-50%, -50%);
        text-align: center;
    }

    .seriesContainer:hover .seriesPoster, .musicContainer:hover .musicPoster {
        opacity: 0.6;
    }

    .addMusicContainer:hover {
        background-color: #e5e7e9;
    }

    .seriesContainer:hover .middle, .musicContainer:hover .middle {
        opacity: 1;
    }

    .seriesDescription {
        padding-top: 50%;
        background-color: none;
        color: white;
        font-size: 13px;
    }

    .seriesPopup, .deleteSeriesConfirm, .musicNew {
        position: fixed; /* Stay in place */
        z-index: 1; /* Sit on top */
        left: 0;
        top: 0;
        width: 100%; 
        height: 100%;
        overflow: auto;
        background-color: rgb(0,0,0); /* Fallback color */
        background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
    }

    .seriesPopupContainer {
        position: absolute;
        background-color: whitesmoke;
        box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2), 0 6px 20px 0 rgba(0,0,0,0.19);
        top: 65%;
        left: 40%;
        transform: translate(0, -50%);
        padding-bottom: 18px;
        width: 450px;
        border-radius: 5px;
        font-size: 15px;
    }

    .seriesPopupHeader {
        padding-top: 5px;
        padding-bottom: 5px;
        padding-right: 10px;
    }

    .seriesPopupContent {
        padding-top: 20px;
        padding-left: 30px;
        padding-right: 50px;
    }

    .editSeriesTitle {
        border: none;
        border-bottom: 1px solid black;
        font-size: 15px;
        background-color: whitesmoke;
        width: 186px;
        cursor: text;
    }

    .editSeriesYear, .editSeriesDropdown {
        border: none;
        border-bottom: 1px solid black;
        font-size: 15px;
        background-color: whitesmoke;
        width: 100px;
    }

    .editSeriesYear::-webkit-outer-spin-button, .editSeriesYear::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .editSeriesTitle:focus, .editSeriesYear:focus, .editSeriesDropdown:focus, .editSeriesNote:focus {
        outline: none !important;
    }

    .editSeriesNote {
        resize: none;
        border: none;
        font-size: 15px;
        background-color: whitesmoke;
        width: 186px;
        height: 50px;
        cursor: text;
    }

    .deleteSeriesConfirmPrompt {
        position: absolute;
        top: 41%;
        left: 46%;
        transform: translate(0, -50%);
        width: 280px;
    }

    input[type="file"]::file-selector-button {
        font-family: 'VT323', monospace;
        margin-bottom: 2px;
        margin-left: 2px;
    }

    /* Button to open new music form */
    .openNewMusicFormBtn {
        border: none;
        background-color: black;

        /* Make button circle */
        display: block;
        height: 8%;
        width: 4%;
        border-radius: 50%;

        /* Make button stick to right bottom corner */
        position: fixed;
        right: 3.5%;
        bottom: 2%;
    }

    .openNewMusicFormBtn:hover {
        cursor: pointer;
    }

    .openNewMusicFormBtn:active {
        transform: translateY(1px);
    }

    /* Position of new music form */
    .newMusicForm {
        position: absolute;
        background-color: #bde6fc;
        box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2), 0 6px 20px 0 rgba(0,0,0,0.19);
        top: 45%;
        left: 40%;
        padding-bottom: 18px;
        padding-top: 18px;
        padding-left: 25px;
        width: 450px;
        border-radius: 5px;
        font-size: 15px;
        animation-name: animateNewMusicForm;
        animation-duration: 0.7s;
    }

    /* Zoom animation when open new music form */
    @keyframes animateNewMusicForm {
        from {transform: scale(0);}
        to   {transform: scale(1);}
    }
</style>

<body>
    <!-- Alert notification -->
    <div id="alert" class="alertContainer" style="display:none;">
        <div id="alertType" style="float:left; color:#8abf75;"></div>
        <div id="alertDesc" style="float:left; color:#8abf75; margin-left:5px;"></div>
    </div>

    <!-- Header text, status & image slideshow -->
    <header>
        <div id="headerContainer" class="headerContainer">
            <!-- Header text -->
            <div class="headerText">
                <h2>
                    Welcome, <?php echo $login['username']; ?><br>
                    
                    <!-- Update status bar message by clicking outside of the bar or press enter -->
                    <input type="text" class="statusBar" id="statusMsg" name="statusMsg" onchange="statusMsgUpdate()" placeholder='Enter status message...' value="<?php error_reporting(E_ALL ^ E_WARNING); echo $header['statusMsg']; ?>" maxlength="45">
                </h2>
            </div>

            <!-- Image slideshow -->
            <div id="slideContainer">
                <div class="slideShowImg fade">
                    <img src="./headerTab/headerImg/<?php echo $header['img1']; ?>" width="500" height="100">
                </div>
                <div class="slideShowImg fade">
                    <img src="./headerTab/headerImg/<?php echo $header['img2']; ?>" width="500" height="100">
                </div>
                <div class="slideShowImg fade">
                    <img src="./headerTab/headerImg/<?php echo $header['img3']; ?>" width="500" height="100">
                </div>
                <div class="slideShowImg fade">
                    <img src="./headerTab/headerImg/<?php echo $header['img4']; ?>" width="500" height="100">
                </div>
            </div>
        </div>
    </header>

    <section>
        <!-- Horizontal navigation bar with logout and username button, emoji, and song -->
        <div class="horNavBar">
            <!-- Logout & username button -->
            <div class="logout">
                <button onclick="location.href='./login/logout.php'">Logout</button>
            </div>
            <div class="username">
                <button><?php echo $login['username']; ?></button>
            </div>

            <!-- Display emoji input from header -->
            <div id="displayHorNavEmoji" style="float:right; padding-right:6px; padding-top:3px; font-size:12px;"><?php echo $header['emoji']; ?></div>
            
            <!-- Display current song playing -->
            <div style="float:left; padding-left:41px; padding-top:5px; font-size:13px;">
                Now Playing:<div id="displayCurrSong" style="float:right; padding-left:5px;">--</div>
            </div>
        </div>

        <!-- Vertical navigation bar -->
        <div id="verNavBar" class="verNavBar">
            <button onclick="navContent('headerNav')">⌨️ Header</button><br>
            <button onclick="navContent('seriesNav'); 
                    document.getElementById('seriesList').style.display='block';">📺 Series</button><br>
            <button onclick="navContent('musicNav')
                    document.getElementById('musicList').style.display='block';">🎧 Music</button><br>
            <button onclick="navContent('noteNav')">📝 Notes</button><br>
    </div>

        <?php include("headerTab/header.php") ?>
        <?php include("musicTab/music.php") ?>
        <?php include("seriesTab/series.php") ?>
        <?php include("notesTab/note.php") ?>
    </section>

    <script>
        function alertPopup(type, desc) {
            document.getElementById("alert").style.display = "block";
            document.getElementById("alertType").innerHTML = type;
            document.getElementById("alertDesc").innerHTML = desc;

            // Close alert in 1 sec
            setTimeout(function() {
                document.getElementById("alert").style.display = "none";
            },1000);
        }
        
        // Display content from vertical navigation
        function navContent(navName) {
            var i, navNone, seriesNone, musicNone;
        
            // Display none from vertical navigation
            navNone = document.getElementsByClassName("navContent");
            // Display none from series navigation
            seriesNone = document.getElementsByClassName("seriesContent");
            // Display none from music navigation
            musicNone = document.getElementsByClassName("musicContent");

            for (i = 0; i < navNone.length; i++) {
                navNone[i].style.display = "none";
            }
            for (i = 0; i < seriesNone.length; i++) {
                seriesNone[i].style.display = "none";
            }
            for (i = 0; i < musicNone.length; i++) {
                musicNone[i].style.display = "none";
            }
            // Display selected vertical navigation content
            document.getElementById(navName).style.display = "block";
        }

        // Display content from series
        function seriesContent(navName) {
            var i, seriesNone;

            // Display none from series navigation
            seriesNone = document.getElementsByClassName("seriesContent");
            for (i = 0; i < seriesNone.length; i++) {
                seriesNone[i].style.display = "none";
            }
            // Display selected series content
            document.getElementById(navName).style.display = "block";
        }

        // Display content from music
        function musicContent(navName) {
            var i, musicNone;
            // Display none from music navigation
            musicNone = document.getElementsByClassName("musicContent");
            for (i = 0; i < musicNone.length; i++) {
                musicNone[i].style.display = "none";
            }
            // Display selected music content
            document.getElementById(navName).style.display = "block";
        }

        /* 
        // Display content from php file to div html
        function displayContent(htmlDiv, phpFile) {
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById(htmlDiv).innerHTML = this.responseText;
                }
            };
            xhttp.open("GET", phpFile, true);
            xhttp.send();
        }
        displayContent("displaySeries", "displaySeries.php");
        displayContent("displayMusic", "displayMusic.php");
        $('#displaySeries').load('displaySeries.php');
        */
    </script>
</body>
</html>