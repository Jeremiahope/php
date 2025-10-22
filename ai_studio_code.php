<?php
// Function to sanitize user input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Database connection (replace with your actual database credentials)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "communication_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create 'feedback' table if it doesn't exist
$sql_create_table = "CREATE TABLE IF NOT EXISTS feedback (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sender_name VARCHAR(255) NOT NULL,
    sender_email VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql_create_table) === FALSE) {
    echo "Error creating table: " . $conn->error;
}

$feedback_submitted = false;
$errors = [];

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sender_name = sanitize_input($_POST["sender_name"]);
    $sender_email = sanitize_input($_POST["sender_email"]);
    $category = sanitize_input($_POST["category"]);
    $message = sanitize_input($_POST["message"]);

    // Basic validation
    if (empty($sender_name)) {
        $errors[] = "Name is required.";
    }
    if (empty($sender_email) || !filter_var($sender_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }
    if (empty($category) || $category == "select") {
        $errors[] = "Please select a category.";
    }
    if (empty($message)) {
        $errors[] = "Message is required.";
    }

    if (empty($errors)) {
        // Insert feedback into database
        $stmt = $conn->prepare("INSERT INTO feedback (sender_name, sender_email, category, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $sender_name, $sender_email, $category, $message);

        if ($stmt->execute()) {
            $feedback_submitted = true;
        } else {
            $errors[] = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Communication Improvement Hub</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1, h2 {
            color: #0056b3;
            text-align: center;
        }
        .intro {
            text-align: center;
            margin-bottom: 30px;
            color: #555;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="email"],
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        .button {
            display: inline-block;
            background: #007bff;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            text-align: center;
        }
        .button:hover {
            background: #0056b3;
        }
        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        ul.error-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        ul.error-list li {
            margin-bottom: 5px;
        }
        .feedback-list {
            margin-top: 40px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        .feedback-item {
            background: #f9f9f9;
            border: 1px solid #eee;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .feedback-item strong {
            color: #007bff;
        }
        .feedback-item .date {
            font-size: 0.8em;
            color: #888;
            float: right;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Communication Improvement Hub</h1>
        <p class="intro">
            Welcome to the institutional communication improvement platform. Your insights are invaluable!
            Please use this space to submit feedback, suggestions, or report communication issues.
            Together, we can build a more transparent and effective communication environment.
        </p>
        
        <?php if ($feedback_submitted): ?>
            <div class="success-message">
                Thank you for your feedback! It has been successfully submitted.
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <p>Please correct the following errors:</p>
                <ul class="error-list">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <h2>Submit Your Feedback</h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label for="sender_name">Your Name:</label>
                <input type="text" id="sender_name" name="sender_name" value="<?php echo isset($_POST['sender_name']) ? $_POST['sender_name'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="sender_email">Your Email:</label>
                <input type="email" id="sender_email" name="sender_email" value="<?php echo isset($_POST['sender_email']) ? $_POST['sender_email'] : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category" required>
                    <option value="select">-- Select a Category --</option>
                    <option value="suggestions" <?php echo (isset($_POST['category']) && $_POST['category'] == 'suggestions') ? 'selected' : ''; ?>>Suggestions for Improvement</option>
                    <option value="issues" <?php echo (isset($_POST['category']) && $_POST['category'] == 'issues') ? 'selected' : ''; ?>>Reporting Communication Issues</option>
                    <option value="recognition" <?php echo (isset($_POST['category']) && $_POST['category'] == 'recognition') ? 'selected' : ''; ?>>Recognizing Good Communication</option>
                    <option value="general" <?php echo (isset($_POST['category']) && $_POST['category'] == 'general') ? 'selected' : ''; ?>>General Feedback</option>
                </select>
            </div>
            <div class="form-group">
                <label for="message">Your Message:</label>
                <textarea id="message" name="message" rows="5" required><?php echo isset($_POST['message']) ? $_POST['message'] : ''; ?></textarea>
            </div>
            <button type="submit" class="button">Submit Feedback</button>
        </form>

        <div class="feedback-list">
            <h2>Recent Feedback</h2>
            <?php
            // Fetch and display recent feedback
            $sql_select_feedback = "SELECT sender_name, category, message, submission_date FROM feedback ORDER BY submission_date DESC LIMIT 5";
            $result = $conn->query($sql_select_feedback);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='feedback-item'>";
                    echo "<span class='date'>" . date("F j, Y, g:i a", strtotime($row["submission_date"])) . "</span>";
                    echo "<strong>" . htmlspecialchars($row["sender_name"]) . "</strong> (Category: " . htmlspecialchars($row["category"]) . ")<br>";
                    echo nl2br(htmlspecialchars($row["message"]));
                    echo "</div>";
                }
            } else {
                echo "<p>No feedback submitted yet.</p>";
            }
            ?>
        </div>

    </div>

</body>
</html>

<?php
// Close database connection
$conn->close();
?>