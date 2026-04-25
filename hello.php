<?php
$servername = "index2.infinityfreeapp.com";
$username = "if0_41584618 ";
$password = "nithya0408";
$dbname = "if0_41584618_bca_hub";
$conn = new mysqli("localhost", "root", "", "bca_hub");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Save data when form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['uName'];
    $email = $_POST['uEmail'];
    $phone = $_POST['uPhone'];

    $stmt = $conn->prepare("INSERT INTO users (name, email, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $phone);

    if ($stmt->execute()) {
        $_SESSION['name'] = $name;
        $message = "success";
    } else {
        $message = "error";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>BCA Hub</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
 <style>
    :root {
      --primary: #4f46e5;
      --secondary: #9333ea;
      --bg: #f8fafc;
      --card: #ffffff;
      --text: #1e293b;
      --border: #e2e8f0;
      --accent: #ef4444;
      --success: #10b981;
    }
    .dark-mode {
      --bg: #0f172a;
      --card: #1e293b;
      --text: #f8fafc;
      --border: #334155;
    }
    * { transition: all 0.3s ease; box-sizing: border-box; }
    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--bg);
      color: var(--text);
      margin: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    nav {
      background: var(--card);
      padding: 1rem 5%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    .logo { font-weight: 700; font-size: 1.5rem; color: var(--primary); }
    .theme-toggle {
      cursor: pointer; padding: 8px 16px; border-radius: 20px;
      border: 2px solid var(--primary); background: transparent;
      color: var(--primary); font-weight: 600;
    }
    .theme-toggle:hover { background: var(--primary); color: white; }
    .container { max-width: 900px; margin: 3rem auto; padding: 0 20px; width: 100%; }
    #successToast {
      position: fixed; top: 20px; left: 50%;
      transform: translateX(-50%) translateY(-100px);
      background: var(--success); color: white;
      padding: 15px 30px; border-radius: 50px;
      font-weight: 600; box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.4);
      z-index: 2000; display: flex; align-items: center; gap: 10px;
      visibility: hidden;
      transition: transform 0.5s, visibility 0.5s;
    }
    #successToast.show { visibility: visible; transform: translateX(-50%) translateY(20px); }
    .card {
      background: var(--card); padding: 3rem; border-radius: 24px;
      box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
      border: 1px solid var(--border); text-align: center;
    }
    .hidden { display: none; }
    .form-group { text-align: left; margin-bottom: 1.5rem; }
    label { font-weight: 600; font-size: 0.9rem; margin-bottom: 5px; display: block; }
    input {
      width: 100%; padding: 14px; border-radius: 12px;
      border: 2px solid var(--border); background: var(--bg); color: var(--text);
    }
    .btn-action {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: white; border: none; padding: 16px; border-radius: 12px;
      width: 100%; font-weight: 700; font-size: 1.1rem; cursor: pointer;
    }
    .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 2rem; }
    .box-item {
      padding: 40px 20px; border: 2px solid var(--border); border-radius: 20px;
      cursor: pointer; font-weight: 700;
    }
    .content-scroll { text-align: left; max-height: 550px; overflow-y: auto; }
    .note-page { background: var(--bg); padding: 25px; border-radius: 15px; margin-bottom: 20px; }
    .question-box { background: rgba(147, 51, 234, 0.1); padding: 15px; border-radius: 10px; margin-bottom: 12px; }
    .back-link { color: var(--accent); cursor: pointer; font-weight: 700; }
  </style>
</head>
<body>

<div id="successToast">✅ Successfully completed your registration!</div>

<nav>
  <div class="logo">BCA <span style="opacity: 0.7;">RESOURCES</span></div>
  <button class="theme-toggle" onclick="document.body.classList.toggle('dark-mode')">🌓 Toggle Theme</button>
</nav>

<div class="container">
  <div id="step1" class="card">
    <h1>Welcome to Student Resource Hub</h1>
    <p>Enter your details to unlock the resource hub dashboard.</p>
    <form id="regForm">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" id="uName" required placeholder="">
      </div>
      <div class="form-group">
        <label>Email ID</label>
        <input type="email" id="uEmail" required placeholder="">
      </div>
      <div class="form-group">
        <label>Phone Number (10 Digits)</label>
        <input type="tel" id="uPhone" pattern="[0-9]{10}" required placeholder="">
      </div>
      <button type="submit" id="submitBtn" class="btn-action">Proceed to Courses</button>
    </form>
  </div>

  <div id="step2" class="card hidden">
    <span class="back-link" onclick="navigate('step1')">← Logout</span>
    <h2>Select Your Course</h2>
    <div class="grid">
      <div class="box-item" onclick="pickSubject('Computer Network')">🌐 Computer Network</div>
      <div class="box-item" onclick="pickSubject('Data Structure')">📈 Data Structure</div>
      <div class="box-item" onclick="pickSubject('Java')">☕ Java</div>
      <div class="box-item" onclick="pickSubject('C++')">💻 C++</div>
    </div>
  </div>

  <div id="step3" class="card hidden">
    <span class="back-link" onclick="navigate('step2')">← Change Subject</span>
    <h2 id="activeSubLabel">Subject Title</h2>
    <div class="grid">
      <div class="box-item" style="border-color: var(--primary)" onclick="loadContent('notes')">📖 View Study Notes</div>
      <div class="box-item" style="border-color: var(--secondary)" onclick="loadContent('paper')">📝 Model Questions</div>
    </div>
  </div>

   <div id="step4" class="card hidden">
    <span class="back-link" onclick="navigate('step3')">← Back to Options</span>
    <div id="contentView" class="content-scroll"></div>
  </div>
</div>

<script>
  // Declare global subject variable
  let currentSubject = "";

  // Resource data for each subject
  const resourceData = {
    "Computer Network": {
      notes: ["Introduction to Networking", "OSI Model", "TCP/IP Protocols", "Routing & Switching"],
      questions: [
        "Explain the OSI layers with examples.",
        "What is subnetting? Give an example.",
        "Define routing protocols and their types.",
        "Differentiate between TCP and UDP."
      ]
    },
    "Data Structure": {
      notes: ["Arrays", "Linked Lists", "Stacks & Queues", "Trees", "Graphs"],
      questions: [
        "Differentiate stack and queue with examples.",
        "Explain binary search tree operations.",
        "What is hashing? Explain with example.",
        "Describe graph traversal techniques."
      ]
    },
    "Java": {
      notes: ["OOP Concepts", "Inheritance", "Polymorphism", "Exception Handling", "Multithreading"],
      questions: [
        "Explain polymorphism with an example.",
        "What is JVM and its role?",
        "Difference between abstract class and interface.",
        "Explain exception handling in Java."
      ]
    },
    "C++": {
      notes: ["Classes & Objects", "Templates", "Operator Overloading", "File Handling", "STL"],
      questions: [
        "Explain operator overloading with example.",
        "What is STL? Explain its components.",
        "Difference between C and C++.",
        "Explain file handling in C++."
      ]
    }
  };

  // Registration form submission
  document.getElementById('regForm').onsubmit = async (e) => {
    e.preventDefault();
    const btn = document.getElementById('submitBtn');
    const toast = document.getElementById('successToast');

    btn.disabled = true;
    btn.innerText = "Processing...";

    try {
      // Simulate success (replace with PHP backend if needed)
      setTimeout(() => {
        toast.classList.add('show');
        setTimeout(() => {
          toast.classList.remove('show');
          navigate('step2');
          btn.disabled = false;
          btn.innerText = "Proceed to Courses";
        }, 2000);
      }, 1000);
    } catch (error) {
      alert("Error connecting to server.");
      btn.disabled = false;
    }
  };

  // Navigation helper
  function navigate(stepId) {
    document.querySelectorAll('.card').forEach(card => card.classList.add('hidden'));
    document.getElementById(stepId).classList.remove('hidden');
  }

  // Pick subject
  function pickSubject(sub) {
    currentSubject = sub;
    document.getElementById('activeSubLabel').innerText = sub;
    navigate('step3');
  }

  // Load content (notes or questions)
  function loadContent(type) {
    const area = document.getElementById('contentView');
    let html = `<h2>${type === 'notes' ? 'Full Study Notes' : 'Model Exam Paper'}</h2><hr>`;

    if (type === 'notes') {
      resourceData[currentSubject].notes.forEach((topic, i) => {
        html += `
          <div class="note-page">
            <h3>Unit ${i+1}: ${topic}</h3>
            <p>This academic unit covers the core concepts of <b>${topic}</b>.
            Review the logical flow and practical applications as per the BCA curriculum standards.</p>
          </div>`;
      });
    } else {
      resourceData[currentSubject].questions.forEach((q, i) => {
        html += `<div class="question-box"><b>Q${i+1}:</b> ${q} 
        <span style="float:right; color:var(--primary); font-weight:bold;">[10 Marks]</span></div>`;
      });
    }

    area.innerHTML = html;
    navigate('step4');
  }
</script>

</body>
</html>