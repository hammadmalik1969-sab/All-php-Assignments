<?php

function checkVotingAge() {

    // Form data catch karo
    $name = $_POST['full_name'];
    $birthYear = $_POST['birth_year'];

    // Current year
    $currentYear = 2026;

    // Age calculate
    $age = $currentYear - $birthYear;

    echo "<h2>Welcome, $name</h2>";

    // Condition check
    if ($age >= 18) {
        echo "<p style='color: green; font-size:20px;'>Verification Successful ✅</p>";
    } else {
        echo "<p style='color: red; font-size:20px;'>Access Denied: Under 18 ❌</p>";
    }
}

// Function call
checkVotingAge();

?>