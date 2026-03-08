<?php
$formErrors = [];
$formData = [
    'name' => '',
    'email' => '',
    'message' => ''
];
$successMessage = '';
//if is POST send
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
// Preuzimanje i trimovanje podataka
    $formData['name'] = trim($_POST['name'] ?? '');
    $formData['email'] = trim($_POST['email'] ?? '');
    $formData['message'] = trim($_POST['message'] ?? '');
//validate name
    if ($formData['name'] === '') {
        $formErrors['name'] = 'Name field is required.';
    }
//EMAIL
    if ($formData['email'] === '') {
        $formErrors['email'] = 'Email is required.';
    } elseif (strpos($formData['email'], '@') < 2) {
        $formErrors['email'] = 'Please provide valid email address.';
    }
//validate message
    if ($formData['message'] === '') {
        $formErrors['message'] = 'Message is required.';
    }

//no errors
    if (empty($formErrors)) {
        $successMessage = 'Your message has been sent successfully.';

        //reset form
        $formData = [
            $name => '',
            $email => '',
            $message => ''
        ];
    }
}
?>

<?php include './partials/menu.php'; ?>

<?php include './partials/header.php'; ?>

<main>
    <div class="container">

        <section class="contact-section">
            <aside class="form-wrapper">
                <form method="POST" action="" class="contact-form">
                    <div class="form-group">
                        <label for='name'>Your Name*</label>
                        <input type="text" name="name" id='name' value="" class="form-control" />
                        <div class="error-wrapper"><?php echo $formErrors['name'] ?? ''; ?></div>
                    </div>
                    <div class="form-group">
                        <label for="email">Your Email*</label>
                        <input type="email" name="email" id="email" value="" class="form-control" />
                        <div class="error-wrapper"><?php echo $formErrors['email'] ?? ''; ?></div>
                    </div>
                    <div class="form-group">
                        <label for="message">Your Message*</label>
                        <textarea name="message" id='message' value='' class="form-control" rows="7"></textarea>
                        <div class="error-wrapper"><?php echo $formErrors['message'] ?? ''; ?></div>
                    </div>
                    <div class="form-group">
                        <button type="submit" name="send" value="contact" class="btn">Send Message</button>
                    </div>
                </form>
                <?php if ($successMessage): ?>
                    <div class="success-wrapper">
                        <?php echo $successMessage; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($formErrors)): ?>
                    <div class="error-wrapper">
                        <ul>
                            <?php foreach ($formErrors as $errorGroup): ?>
                                <?php
                                if (is_array($errorGroup)) {
                                    foreach ($errorGroup as $error) {
                                        echo "<li>$error</li>";
                                    }
                                } else {
                                    echo "<li>$errorGroup</li>";
                                }
                                ?>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <!--Nisam se dobro snasla u ovoj formi. Molim objasnjenje da bolje 
                skapiram u cemu gresim kad je forma u pitanju. Srdacan Pozdrav! :)-->
            </aside>
            <?php include './partials/contact.php'; ?>
            <div class="contact-map">
                <iframe src="<?php echo $contactMap ?>"></iframe>
            </div>

        </section>
    </div>
</main>

<?php include './partials/social.php'; ?>

<?php include './partials/footer.php'; ?>
