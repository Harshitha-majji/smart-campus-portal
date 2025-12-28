<!DOCTYPE html>
<html>
<head>
    <title>Student Help Bot</title>
    <link rel="stylesheet" href="chatbot.css">
</head>
<body>

<div class="chat-container">
    <h2>🤖 Student Help Bot</h2>

    <div id="chatbox"></div>

    <div class="input-area">
        <input type="text" id="userInput" placeholder="Ask something..." />
        <button onclick="sendMessage()">Send</button>
    </div>
</div>

<script>
function sendMessage() {
    let input = document.getElementById("userInput");
    let msg = input.value.trim();
    if (msg === "") return;

    let chat = document.getElementById("chatbox");

    chat.innerHTML += `<div class="user">You: ${msg}</div>`;

    let reply = getBotReply(msg.toLowerCase());

    setTimeout(() => {
        chat.innerHTML += `<div class="bot">Bot: ${reply}</div>`;
        chat.scrollTop = chat.scrollHeight;
    }, 500);

    input.value = "";
}

function getBotReply(msg) {

    if (msg.includes("assignment"))
        return "You can view and submit assignments in the Assignments section.";

    if (msg.includes("attendance"))
        return "Attendance can be viewed in the Attendance page.";

    if (msg.includes("marks"))
        return "Marks are available in the Marks section.";

    if (msg.includes("notes"))
        return "Notes are available in the Notes section.";

    if (msg.includes("exam"))
        return "Check the Exam Timetable from dashboard.";

    if (msg.includes("login"))
        return "Use your registered username and password to login.";

    if (msg.includes("help"))
        return "You can ask about assignments, attendance, marks or exams.";

    return "Sorry 😕 I didn't understand. Try asking about attendance, marks, or assignments.";
}
</script>

</body>
</html>
