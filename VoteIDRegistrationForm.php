<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Voter ID Registration</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        form { border:2px solid black; background: white; padding: 20px; border-radius: 8px; width: 480px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 7px; margin-top: 5px; }
        .error { color: red; font-size: 14px; }
    </style>
</head>

<body>

<h2>Voter ID Registration Form</h2>

<?php
function clean_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

$fullname = $email = $address = $province = $district = "";
$gender = $marital = $citizenship = "";
$confirm_info = $nepali_citizen = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validation
    if (empty($_POST["fullname"])) $errors['fullname'] = "Full Name is required.";
    else {
        $fullname = clean_input($_POST["fullname"]);
        if (strlen($fullname) < 3) $errors['fullname'] = "Full name must be at least 3 characters.";
    }

    if (empty($_POST["email"])) $errors['email'] = "Email is required.";
    else {
        $email = clean_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            $errors['email'] = "Invalid email format.";
    }

    if (empty($_POST["address"])) $errors['address'] = "Address is required.";
    else $address = clean_input($_POST["address"]);

    if (empty($_POST["province"])) $errors['province'] = "Province is required.";
    else $province = clean_input($_POST["province"]);

    if (empty($_POST["district"])) $errors['district'] = "District is required.";
    else $district = clean_input($_POST["district"]);

    if (empty($_POST["gender"])) $errors['gender'] = "Gender is required.";
    else $gender = clean_input($_POST["gender"]);

    if (empty($_POST["marital"])) $errors['marital'] = "Marital status is required.";
    else $marital = clean_input($_POST["marital"]);

    if (empty($_POST["citizenship"])) $errors['citizenship'] = "Citizenship number is required.";
    else {
        $citizenship = clean_input($_POST["citizenship"]);
        if (strlen($citizenship) < 6 || strlen($citizenship) > 20)
            $errors['citizenship'] = "Must be 6–20 characters.";
    }

    if (empty($_POST["confirm_info"])) $errors['confirm_info'] = "Please confirm information.";
    else $confirm_info = "yes";

    if (empty($_POST["nepali_citizen"])) $errors['nepali_citizen'] = "You must confirm you are Nepali citizen.";
    else $nepali_citizen = "yes";

    // File Upload Validation
    if (!empty($_FILES["cit_front"]["name"])) {
        $frontExt = strtolower(pathinfo($_FILES["cit_front"]["name"], PATHINFO_EXTENSION));
        if (!in_array($frontExt, ["jpg", "jpeg", "png"])) $errors['cit_front'] = "Front image must be JPG/PNG.";
        if ($_FILES["cit_front"]["size"] > 2 * 1024 * 1024) $errors['cit_front'] = "Max size 2MB.";
    } else $errors['cit_front'] = "Front image required.";

    if (!empty($_FILES["cit_back"]["name"])) {
        $backExt = strtolower(pathinfo($_FILES["cit_back"]["name"], PATHINFO_EXTENSION));
        if (!in_array($backExt, ["jpg", "jpeg", "png"])) $errors['cit_back'] = "Back image must be JPG/PNG.";
        if ($_FILES["cit_back"]["size"] > 2 * 1024 * 1024) $errors['cit_back'] = "Max size 2MB.";
    } else $errors['cit_back'] = "Back image required.";

    // If no errors → upload and success
    if (empty($errors)) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $timestamp = time();
        $frontName = "front_$timestamp.$frontExt";
        $backName  = "back_$timestamp.$backExt";

        move_uploaded_file($_FILES["cit_front"]["tmp_name"], $uploadDir . $frontName);
        move_uploaded_file($_FILES["cit_back"]["tmp_name"], $uploadDir . $backName);

        echo "<h3 style='color:green'>Form Submitted Successfully!</h3>";
    }
}
?>

<form action="" method="POST" enctype="multipart/form-data">

    <label>Full Name</label>
    <input type="text" name="fullname" value="<?= $fullname ?>">
    <span class="error"><?= $errors['fullname'] ?? "" ?></span>

    <label>Email</label>
    <input type="email" name="email" value="<?= $email ?>">
    <span class="error"><?= $errors['email'] ?? "" ?></span>

    <label>Address</label>
    <textarea name="address" rows="3"><?= $address ?></textarea>
    <span class="error"><?= $errors['address'] ?? "" ?></span>

    <label>Province</label>
    <select name="province">
        <option value="">--Select Province--</option>
        <?php
        $provinces = [
            "Province 1","Madhesh Province","Bagmati Province",
            "Gandaki Province","Lumbini Province",
            "Karnali Province","Sudurpashchim Province"
        ];
        foreach ($provinces as $p) {
            $selected = ($province == $p) ? "selected" : "";
            echo "<option $selected>$p</option>";
        }
        ?>
    </select>
    <span class="error"><?= $errors['province'] ?? "" ?></span>

    <label>District</label>
    <input type="text" name="district" value="<?= $district ?>">
    <span class="error"><?= $errors['district'] ?? "" ?></span>

    <label>Gender</label>
    <input type="radio" name="gender" value="Male" <?= ($gender=="Male"?"checked":"") ?>> Male
    <input type="radio" name="gender" value="Female" <?= ($gender=="Female"?"checked":"") ?>> Female
    <input type="radio" name="gender" value="Other" <?= ($gender=="Other"?"checked":"") ?>> Other
    <span class="error"><?= $errors['gender'] ?? "" ?></span>

    <label>Marital Status</label>
    <input type="radio" name="marital" value="Single" <?= ($marital=="Single"?"checked":"") ?>> Single
    <input type="radio" name="marital" value="Married" <?= ($marital=="Married"?"checked":"") ?>> Married
    <input type="radio" name="marital" value="Other" <?= ($marital=="Other"?"checked":"") ?>> Other
    <span class="error"><?= $errors['marital'] ?? "" ?></span>

    <label>Citizenship No.</label>
    <input type="text" name="citizenship" value="<?= $citizenship ?>">
    <span class="error"><?= $errors['citizenship'] ?? "" ?></span>

    <label>Citizenship Front</label>
    <input type="file" name="cit_front">
    <span class="error"><?= $errors['cit_front'] ?? "" ?></span>

    <label>Citizenship Back</label>
    <input type="file" name="cit_back">
    <span class="error"><?= $errors['cit_back'] ?? "" ?></span>

    <br><br>
    <label><input type="checkbox" name="confirm_info" <?= ($confirm_info?"checked":"") ?>> I confirm my information is correct</label>
    <span class="error"><?= $errors['confirm_info'] ?? "" ?></span>

    <label><input type="checkbox" name="nepali_citizen" <?= ($nepali_citizen?"checked":"") ?>> I am a Nepali citizen</label>
    <span class="error"><?= $errors['nepali_citizen'] ?? "" ?></span>

    <br><br>
    <button type="submit">Submit</button>

</form>

</body>
</html>
