
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include_once('config.php');

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$movie_id = (int) ($_POST['movie_id'] ?? $_GET['id'] ?? 0);

if (isset($_POST['submit'])) {

    $user_id = (int) $_SESSION['id'];
    $nr_tickets = (int) ($_POST['nr_tickets'] ?? 0);
    $date = trim($_POST['date'] ?? '');
    $time = trim($_POST['time'] ?? '');
    $is_approved = 'false';

    if ($movie_id <= 0 || $nr_tickets <= 0 || empty($date) || empty($time)) {
        die("Please fill in all fields correctly.");
    }

    try {
        $checkMovie = $conn->prepare(
            "SELECT id FROM movies WHERE id = :id"
        );

        $checkMovie->execute([
            ':id' => $movie_id
        ]);

        if (!$checkMovie->fetch()) {
            die("Movie not found.");
        }

        $sql = "INSERT INTO bookings
                (`usser-id`, `movie-id`, `number-of-tickets`, `date`, `is-aproved`, `time`)
                VALUES
                (:user_id, :movie_id, :nr_tickets, :date, :is_approved, :time)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ':user_id' => $user_id,
            ':movie_id' => $movie_id,
            ':nr_tickets' => $nr_tickets,
            ':date' => $date,
            ':is_approved' => $is_approved,
            ':time' => $time
        ]);

        header("Location: bookings.php");
        exit;

    } catch (PDOException $e) {
        die("Booking Error: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Tickets - MovieZone</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #101014;
            color: white;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #08080b;
            padding: 15px;
        }

        .navbar-brand {
            color: #e50914;
            font-size: 26px;
            font-weight: bold;
        }

        .booking-box {
            background: #1c1c22;
            padding: 35px;
            border-radius: 12px;
            max-width: 550px;
            margin: 60px auto;
            box-shadow: 0 5px 20px rgba(0,0,0,0.4);
        }

        h2 {
            color: #e50914;
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            margin-bottom: 8px;
            font-weight: bold;
        }

        .form-control {
            background: #292930;
            color: white;
            border: 1px solid #444;
            padding: 11px;
        }

        .form-control:focus {
            background: #292930;
            color: white;
            border-color: #e50914;
            box-shadow: none;
        }

        input[type="date"],
        input[type="time"] {
            color-scheme: dark;
        }

        .btn-book {
            background: #e50914;
            color: white;
            width: 100%;
            padding: 12px;
            font-weight: bold;
            border: none;
            margin-top: 15px;
        }

        .btn-book:hover {
            background: #b80710;
            color: white;
        }

        .back-link {
            color: #aaa;
            text-decoration: none;
        }

        .back-link:hover {
            color: #e50914;
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container">
        <a href="home.php" class="navbar-brand">MovieZone</a>
        <a href="bookings.php" class="btn btn-outline-danger">My Bookings</a>
    </div>
</nav>

<div class="container">
    <div class="booking-box">

        <h2>Book Your Tickets</h2>

        <?php if ($movie_id <= 0): ?>

            <div class="alert alert-danger">
                Movie ID is missing. Please return to the movie page and try again.
            </div>

        <?php else: ?>

            <form action="book.php?id=<?php echo $movie_id; ?>" method="POST">

                <input type="hidden" name="movie_id"
                       value="<?php echo $movie_id; ?>">

                <div class="mb-3">
                    <label>Number of Tickets</label>
                    <input type="number"
                           name="nr_tickets"
                           class="form-control"
                           min="1"
                           max="10"
                           required>
                </div>

                <div class="mb-3">
                    <label>Select Date</label>
                    <input type="date"
                           name="date"
                           class="form-control"
                           min="<?php echo date('Y-m-d'); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label>Select Time</label>
                    <input type="time"
                           name="time"
                           class="form-control"
                           required>
                </div>

                <button type="submit" name="submit" class="btn btn-book">
                    Book Tickets
                </button>

            </form>

        <?php endif; ?>

        <div class="text-center mt-4">
            <a href="list_movies.php" class="back-link">
                Back to Movies
            </a>
        </div>

    </div>
</div>

</body>
</html>
