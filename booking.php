<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Campus Clinic Booking</title>
        <link rel="stylesheet" href="booking.css">
        <link rel="icon" href="https://www.stimunoz.edu.ph/wp-content/uploads/2023/03/cropped-STI-College-Munoz-EDSA.png">
    </head>
    <body>

        <div class="bookingmain">
            <h1>Booking Form</h1>
            <form action="submitted_booking.php" method="POST">
                <label>Name:</label>
                <input type="text" id="name" name="name" required>

                <label>Email:</label>
                <input type="email" id="email" name="email" required>

                <label>Age:</label>
                <input type="number" id="age" name="age" min="1" max="120" required>

                <label>Strand/Course:</label>
                <select id="strand" name="strand" required>
                <option value="" disabled selected>Select a strand or course</option>
                <option value="STEM">STEM (Science, Technology, Engineering & Mathematics)</option>
                <option value="ABM">ABM (Accountancy, Business & Management)</option>
                <option value="HUMSS">HUMSS (Humanities & Social Sciences)</option>
                <option value="GAS">GAS (General Academic Strand)</option>
                <option value="TVL">TVL (Technical-Vocational-Livelihood)</option>
                <option value="ICT">ICT (Information & Communication Technology)</option>
                <option value="BSIT">Bachelor of Science in Information Technology</option>
                <option value="BSTM">Bachelor of Science in Tourism Management</option>
                </select>

                <label>Student Number ID:</label>
                <input type="number" id="id" name="id" required>

                <label>Grade Year Level:</label>
                <input type="number" id="yearlevel" name="yearlevel" required>
                

                <label>Phone Number:</label>
                <input type="number" id="pnumber" name="pnumber" required>


            <label>Beds Available:</label>
            <select id="bed" name="bed">
                <option value="bed1">Bed 1 (Not Available)</option>
                <option value="bed2">Bed 2</option>
                <option value="bed3">Bed 3 (Not Available)</option>
                <option value="bed4">No bed</option>
            </select>

            <label>Additional Comments:</label>
            <textarea id="comments" name="comments"></textarea>

            <button type="submit">Submit</button>
        </form>
        </div>
    </body>
</html>