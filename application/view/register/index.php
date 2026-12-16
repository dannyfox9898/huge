<div class="container">

    <!-- echo out the system feedback (error and success messages) -->
    <?php $this->renderFeedbackMessages(); ?>

    <!-- login box on left side -->
    <div class="login-box" style="width: 50%; display: block;">
        <h2>Register a new account</h2>

        <!-- register form -->
        <form method="post" action="<?php echo Config::get('URL'); ?>register/register_action">
            <!-- the user name input field uses a HTML5 pattern check -->
            <input type="text" pattern="[a-zA-Z0-9]{2,64}" name="user_name" placeholder="Username (letters/numbers, 2-64 chars)" required />
            <input type="text" name="user_email" placeholder="email address" required />
            <input type="text" name="user_email_repeat" placeholder="repeat email address (to prevent typos)" required />
            <input type="password" name="user_password_new" pattern=".{6,}" placeholder="Password (6+ characters)" required autocomplete="off" />
            <input type="password" name="user_password_repeat" pattern=".{6,}" required placeholder="Repeat your password" autocomplete="off" />
            <br>
            <label for="user_account_type">Rolle / Gruppe:</label>
                <select id="user_account_type" name="user_account_type" required>
                <?php foreach ($this->roles as $role) { ?>
                <option value="<?php echo (int)$role->rollen_id; ?>"
                    <?php if ((int)$role->rollen_id === 2) { echo ' selected="selected"'; } ?>>
                    <?php echo htmlspecialchars($role->rollen_name, ENT_QUOTES, 'UTF-8'); ?>
                </option>
                <?php } ?>
                </select>
                <br><br>
            <input type="submit" value="Register" />
        </form>
    </div>
</div>

