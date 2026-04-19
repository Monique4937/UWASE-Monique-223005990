<?php
// DB CONFIG
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'student_registration';

$msg = '';

// CONNECT
$db = new mysqli($dbHost, $dbUser, $dbPass);
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

// CREATE DATABASE
$db->query("CREATE DATABASE IF NOT EXISTS `$dbName`");
$db->select_db($dbName);

// CREATE TABLE
$table = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    dob DATE,
    email VARCHAR(150),
    mobile VARCHAR(20),
    gender VARCHAR(10),
    address TEXT,
    city VARCHAR(100),
    pincode VARCHAR(20),
    state VARCHAR(100),
    country VARCHAR(100),
    hobbies VARCHAR(255),
    other_hobby VARCHAR(255),
    course_applied VARCHAR(50)
)";
$db->query($table);

// CLEAN FUNCTION
function clean($val) {
    return htmlspecialchars(trim($val));
}

// FORM SUBMIT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $first = clean($_POST['first_name']);
    $last = clean($_POST['last_name']);
    $email = clean($_POST['email']);
    $mobile = clean($_POST['mobile']);
    $gender = clean($_POST['gender']);

    $day = $_POST['day'];
    $month = $_POST['month'];
    $year = $_POST['year'];

    $address = clean($_POST['address']);
    $city = clean($_POST['city']);
    $pincode = clean($_POST['pincode']);
    $state = clean($_POST['state']);
    $country = clean($_POST['country']);

    $course = clean($_POST['course']);
    $other = clean($_POST['other_hobby']);

    $hobbies = $_POST['hobbies'] ?? [];
    $hobbyStr = implode(", ", array_map('clean', $hobbies));

    if (!$first || !$last || !$email || !$mobile || !$gender) {
        $msg = "Please fill required fields";
    } else {

        $dob = "$year-$month-$day";

        $stmt = $db->prepare("INSERT INTO students 
        (first_name,last_name,dob,email,mobile,gender,address,city,pincode,state,country,hobbies,other_hobby,course_applied)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

        $stmt->bind_param("ssssssssssssss",
            $first,$last,$dob,$email,$mobile,$gender,
            $address,$city,$pincode,$state,$country,
            $hobbyStr,$other,$course
        );

        if ($stmt->execute()) {
            $msg = "Registration successful!";
        } else {
            $msg = "Error: " . $stmt->error;
        }
    }
}

// KEEP DATA
$data = $_POST;
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Form</title>

<style>
body {
    margin:0;
    font-family:Segoe UI;
    background:linear-gradient(135deg,#4f46e5,#06b6d4);
}

.container {
    background:#fff;
    max-width:900px;
    margin:40px auto;
    padding:25px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

h1 {
    text-align:center;
}

.row {
    display:flex;
    gap:10px;
    margin-bottom:12px;
}

label {
    width:150px;
}

input, select, textarea {
    flex:1;
    padding:8px;
    border-radius:6px;
    border:1px solid #ccc;
}

button {
    padding:10px 20px;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

.submit {
    background:#4f46e5;
    color:#fff;
}

.reset {
    background:#ddd;
}

.message {
    text-align:center;
    margin-bottom:10px;
    color:green;
}
</style>
</head>

<body>

<div class="container">

<h1>Student Registration Form</h1>

<?php if($msg): ?>
<div class="message"><?= $msg ?></div>
<?php endif; ?>

<form method="post">

<div class="row">
<label>First Name</label>
<input type="text" name="first_name" value="<?= $data['first_name'] ?? '' ?>">
</div>

<div class="row">
<label>Last Name</label>
<input type="text" name="last_name" value="<?= $data['last_name'] ?? '' ?>">
</div>

<div class="row">
<label>DOB</label>
<input type="text" name="day" placeholder="Day">
<input type="text" name="month" placeholder="Month">
<input type="text" name="year" placeholder="Year">
</div>

<div class="row">
<label>Email</label>
<input type="text" name="email">
</div>

<div class="row">
<label>Mobile</label>
<input type="text" name="mobile">
</div>

<div class="row">
<label>Gender</label>
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female
</div>

<div class="row">
<label>Country</label>

<!-- 🔴 HERE IS YOUR DROPDOWN -->
<select name="country">

<?php
// 🔴 EDIT COUNTRIES HERE
$countries = ['Rwanda','Kenya','Uganda','Tanzania','USA','UK'];

foreach($countries as $c):
?>

<option value="<?= $c ?>" <?= ($data['country'] ?? '') == $c ? 'selected' : '' ?>>
<?= $c ?>
</option>

<?php endforeach; ?>

</select>

</div>

<div class="row">
<label>Hobbies</label>
<input type="checkbox" name="hobbies[]" value="Reading"> Reading
<input type="checkbox" name="hobbies[]" value="Music"> Music
</div>

<div class="row">
<label>Course</label>
<input type="radio" name="course" value="BCA"> BCA
<input type="radio" name="course" value="BSc"> BSc
</div>

<br>

<button class="submit">Submit</button>
<button type="reset" class="reset">Reset</button>

</form>

</div>

</body>
</html>