<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Knowledge Loss Risk Analyzer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * {
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            margin: 0;
            background-color: #f2f5f9;
        }

        /* ===== HEADER ===== */
        .header {
            background: linear-gradient(90deg, #0f4c81, #1f6fb2);
            color: #fff;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }

        .nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 25px;
            font-weight: 500;
        }

        .nav a:hover {
            text-decoration: underline;
        }

        /* ===== MAIN ===== */
        .container {
            padding: 25px;
        }

        .grid {
            display: grid;
            grid-template-columns: 40% 58%;
            gap: 20px;
        }

        .card {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            padding: 20px;
        }

        .card-title {
            background-color: #1f6fb2;
            color: #fff;
            padding: 10px 15px;
            border-radius: 6px;
            margin: -20px -20px 20px -20px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 14px;
            font-size: 14px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #333;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .btn {
            margin-top: 20px;
            width: 100%;
            padding: 10px;
            background-color: #1f6fb2;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            background-color: #155a91;
        }

        .info-box {
            background: #f4f6f8;
            padding: 15px;
            border-radius: 6px;
            font-size: 16px;
            color: #444;
        }

        @media (max-width: 900px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }


        /* ===== DRAG & DROP UPLOAD ===== */
        .file-name {
    font-size: 13px;
    color: #555;
    margin-top: 8px;
    word-break: break-all;
}

.box__input label:hover strong {
    text-decoration: underline;
}


.box {
    position: relative;
    padding: 40px 20px;
    border: 2px dashed #b5c7d3;
    border-radius: 10px;
    background-color: #f8fbfd;
    text-align: center;
    transition: all 0.3s ease;
}

.box.is-dragover {
    background-color: #eef6fc;
    border-color: #1f6fb2;
}

.box__input {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 14px;
}

.box__input label {
    cursor: pointer;
    font-size: 15px;
    color: #333;
}

.box__input strong {
    color: #1f6fb2;
    font-weight: 600;
}

.box__dragndrop {
    color: #666;
}

.box__file {
    width: 0.1px;
    height: 0.1px;
    opacity: 0;
    position: absolute;
    z-index: -1;
}

.box__button {
    margin-top: 15px;
    padding: 10px 24px;
    border: none;
    border-radius: 6px;
    background-color: #1f6fb2;
    color: #fff;
    font-size: 14px;
    cursor: pointer;
}

.box__button:hover {
    background-color: #155a91;
}

/* Status messages */
.box__uploading,
.box__success,
.box__error {
    display: none;
    margin-top: 15px;
    font-size: 14px;
}

.box__success {
    color: #2e7d32;
}

.box__error {
    color: #d93025;
}


.box.is-dragover strong {
    color: #0d5ea6;
}


    </style>
</head>
<body>

<!-- ===== HEADER ===== -->
<div class="header">
    <h1>Knowledge Loss Risk Analyzer</h1>
    <div class="nav">
        <a href="home.php">Home</a>
        <a href="reports.php">Reports</a>
        <a href="about.php">About</a>
    </div>
</div>

<!-- ===== CONTENT ===== -->
<div class="container">

    <div class="grid">

        <!-- EMPLOYEE INPUT -->
        <div class="card">
            <div class="card-title">Employee Information</div>

            <form action="result.php" method="post" enctype="multipart/form-data">
                

                <div class="form-group">
                    <label>Employee Name</label>
                    <input type="text" name="name" required>
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <input type="text" name="role" required>
                </div>

                <div class="form-group">
                    <label>Experience (Years)</label>
                    <input type="number" name="experience" required>
                </div>

                <div class="form-group">
                    <label>Department</label>
                    <input type="text" name="department">
                </div>

                <div class="form-group">
                    <label>Knowledge Sharing Level</label>
                    <select name="sharing">
                        <option value="High">High</option>
                        <option value="Partial">Partial</option>
                        <option value="Low">Low</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Critical Dependency</label>
                    <select name="dependency">
                        <option value="High">High</option>
                        <option value="Medium">Medium</option>
                        <option value="Low">Low</option>
                    </select>
                </div>

                

              <div class="form-group">
    <label style="font-weight:600;">Knowledge Document Upload</label>
    

    <!-- Drag & Drop Upload (NO extra form) -->
    <div class="box">
        <div class="box__input">
    <input class="box__file" type="file" name="knowledge_file" id="file" accept=".pdf,.doc,.docx,.txt">
    <label for="file">
        <strong class="file-label-text">Choose a file</strong>
        <span class="box__dragndrop"> or drag it here</span>
    </label>
    <p class="file-name" id="file-name">No file selected</p>
</div>


        <div class="box__uploading">Uploading…</div>
        <div class="box__success">File ready ✔</div>
        <div class="box__error">Error! Please try again.</div>
    </div>
</div>



                <button type="submit" class="btn">Check Risk Score</button>
            </form>
        </div>

        <!-- INFO / DESCRIPTION -->
        <div class="card">
    <div class="card-title">Assessment Guidelines</div>

    <div class="info-box">
        <ul style="padding-left:18px; margin:0;">
            <li>Provide accurate employee and role information to ensure precise risk evaluation.</li>
            <li>Upload relevant knowledge documents to simulate documented organizational assets.</li>
            <li>Risk score is derived from dependency level, experience, and knowledge sharing patterns.</li>
            <li>Higher scores indicate increased operational risk due to potential knowledge loss.</li>
            <li>Assessment results support proactive mitigation and succession planning.</li>
        </ul>
    </div>
</div>


    </div>
</div>

<script>
(function () {
    var box = document.querySelector('.box');

    if (!box) return;

    ['drag', 'dragstart', 'dragend', 'dragover', 'dragenter', 'dragleave', 'drop']
        .forEach(event => box.addEventListener(event, e => e.preventDefault()));

    ['dragover', 'dragenter']
        .forEach(event => box.addEventListener(event, () => box.classList.add('is-dragover')));

    ['dragleave', 'dragend', 'drop']
        .forEach(event => box.addEventListener(event, () => box.classList.remove('is-dragover')));
})();
</script>

<script>
const fileInput = document.getElementById('file');
const fileNameText = document.getElementById('file-name');
const labelText = document.querySelector('.file-label-text');

fileInput.addEventListener('change', function () {
    if (this.files && this.files.length > 0) {
        fileNameText.textContent = this.files[0].name;
        labelText.textContent = "Change file";
    } else {
        fileNameText.textContent = "No file selected";
        labelText.textContent = "Choose a file";
    }

box.addEventListener("drop", function (e) {
        e.preventDefault();
        const files = e.dataTransfer.files;

        if (files.length > 0) {
            fileInput.files = files;
            fileNameText.textContent = files[0].name;
            labelText.textContent = "Change file";
        }
    });

    box.addEventListener("dragover", function (e) {
        e.preventDefault();
    });

});
</script>


</body>
</html>
