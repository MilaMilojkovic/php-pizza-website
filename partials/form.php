<?php ?>

 <form method="POST" action="" class="contact-form">
                    <div class="form-group">
                        <label for='name'>Your Name*</label>
                        <input type="text" name="name" id='name' value="" class="form-control" />
                        <div class="error-wrapper"></div>
                    </div>
                    <div class="form-group">
                        <label for="email">Your Email*</label>
                        <input type="email" name="email" id="email" value="" class="form-control" />
                        <div class="error-wrapper"></div>
                    </div>
                    <div class="form-group">
                        <label for="message">Your Message*</label>
                        <textarea name="message" id='message' value='' class="form-control" rows="7"></textarea>
                        <div class="error-wrapper"></div>
                    </div>
                    <div class="form-group">
                        <button type="submit" name="send" value="contact" class="btn">Send Message</button>
                    </div>
                </form>

