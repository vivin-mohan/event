  <a href="suma.html">Back</a>

php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "vishvivin@gmail.com"; 
    $subject = "New Event Submitted on Students Hub";

    // Gather user input
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $college = $_POST['college'];
    $location = $_POST['location'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $upi = $_POST['upi'];

    // Build message
    $message = "
    Name: $name\n
    Phone: $phone\n
    Email: $email\n
    Department: $department\n
    College: $college\n
    Location: $location\n
    Start Date: $start_date\n
    End Date: $end_date\n
    UPI ID: $upi\n
    ";

    // Email header
    $headers = "From: $email";

    // Handle file (image)
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $tmpName = $_FILES['photo']['tmp_name'];
        $filename = $_FILES['photo']['name'];
        $filetype = $_FILES['photo']['type'];
        $filedata = file_get_contents($tmpName);
        $encoded = chunk_split(base64_encode($filedata));

        $boundary = md5(time());
        $headers .= "\nMIME-Version: 1.0\nContent-Type: multipart/mixed; boundary=\"$boundary\"";

        $body = "--$boundary\n";
        $body .= "Content-Type: text/plain; charset=\"utf-8\"\n\n";
        $body .= $message . "\n";
        $body .= "--$boundary\n";
        $body .= "Content-Type: $filetype; name=\"$filename\"\n";
        $body .= "Content-Transfer-Encoding: base64\n";
        $body .= "Content-Disposition: attachment; filename=\"$filename\"\n\n";
        $body .= $encoded . "\n";
        $body .= "--$boundary--";

        mail($to, $subject, $body, $headers);
    } else {
        mail($to, $subject, $message, $headers);
    }

    echo "Event submitted successfully!";
}
?>

</body>
</html>