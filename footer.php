<footer class="footer">
    </footer>

    <button class="scroll-to-top">↑</button>

    <div class="modal" id="contactModal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2><?php the_field("modal_title")?></h2>
            <form class="contact-form">
                <label for="name"><?php the_field("modal_name")?></label>
                <input type="text" id="name" name="name" required>
                
                <label for="email"><?php the_field("modal_email")?></label>
                <input type="email" id="email" name="email" required>
                
                <label for="message"><?php the_field("modal_message")?></label>
                <textarea id="message" name="message" rows="5" required></textarea>
                
                <button type="submit" class="send-button">Send</button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>

<?php wp_footer(); ?>
</body>
</html>