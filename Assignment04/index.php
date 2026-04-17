<?php 
// Include the header.php file to start the page structure
include 'header.php'; 
?>

<main class="container my-5">
    <div class="row">
        <div class="col-md-8">
            <h1 class="display-4 fw-bold mb-4">Latest Headlines</h1>
            
            <article class="mb-5">
                <h2 class="h3">The Power of the DRY Principle in Web Development</h2>
                <p class="text-muted">Published on <?php echo date("l, F j, Y"); ?></p>
                <p class="lead">Building a new portal for Dawn News highlights a fundamental rule of programming: <strong>Don't Repeat Yourself (DRY)</strong>.</p>
                <p>By splitting our website into reusable components like <code>header.php</code> and <code>footer.php</code>, we eliminate the need to manually update 500 different news articles every time the navigation bar changes. Using the PHP <code>include</code> or <code>require</code> statement allows the server to stitch these components together dynamically before serving them to the user.</p>
                <a href="#" class="btn btn-primary">Read More</a>
            </article>

            <article class="mb-5">
                <h2 class="h3">Bootstrap 5: Styling Modern News Portals</h2>
                <p class="text-muted">Published on <?php echo date("l, F j, Y", strtotime("-1 day")); ?></p>
                <p>Bootstrap 5 provides a powerful, responsive framework for creating modern user interfaces. In this project, we've implemented a clean, professional navbar and a dark, stylish footer, ensuring that Dawn News remains accessible on all devices.</p>
                <a href="#" class="btn btn-outline-primary">Read More</a>
            </article>
        </div>
        
        <aside class="col-md-4">
            <div class="p-4 mb-3 bg-light rounded">
                <h4 class="fst-italic">About Dawn News</h4>
                <p class="mb-0">Dawn News is a premier digital news portal committed to delivering high-quality, real-time news across various domains including World, Business, and Technology.</p>
            </div>

            <div class="p-4">
                <h4 class="fst-italic">Quick Links</h4>
                <ol class="list-unstyled mb-0">
                    <li><a href="#">Archives</a></li>
                    <li><a href="#">Subscribe</a></li>
                    <li><a href="#">Contact Us</a></li>
                </ol>
            </div>
        </aside>
    </div>
</main>

<?php 
// Include the footer.php file to close the page structure
include 'footer.php'; 
?>