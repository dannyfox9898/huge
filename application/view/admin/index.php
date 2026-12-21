<div class="container">
    <h1>Admin/index</h1>

    <div class="box">

        <!-- echo out the system feedback (error and success messages) -->
        <?php $this->renderFeedbackMessages(); ?>

        <h3>What happens here ?</h3>

        <div>
            This controller/action/view shows a list of all users in the system. with the ability to soft delete a user
            or suspend a user.
        </div>
        <div>
            <table class="overview-table">
                <thead>
                <tr>
                    <td>Id</td>
                    <td>Avatar</td>
                    <td>Username</td>
                    <td>User's email</td>
                    <td>Activated ?</td>
                    <td>Link to user's profile</td>
                    <td>Role</td>
                    <td>suspension Time in days</td>
                    <td>Soft delete</td>
                    <td>Submit</td>
                </tr>
                </thead>
                <?php foreach ($this->users as $user) { ?>
                    <tr class="<?= ($user->user_active == 0 ? 'inactive' : 'active'); ?>">
                        <td><?= $user->user_id; ?></td>
                        <td class="avatar">
                            <?php if (isset($user->user_avatar_link)) { ?>
                                <img src="<?= $user->user_avatar_link; ?>"/>
                            <?php } ?>
                        </td>
                        <td><?= $user->user_name; ?></td>
                        <td><?= $user->user_email; ?></td>
                        <td><?= ($user->user_active == 0 ? 'No' : 'Yes'); ?></td>
                        <td>
                            <a href="<?= Config::get('URL') . 'profile/showProfile/' . $user->user_id; ?>">Profile</a>
                        </td>
                        <td>
                            <form method="post" action="<?php echo Config::get('URL'); ?>admin/updateRole">
                                <input type="hidden" name="user_id" value="<?php echo (int)$user->user_id; ?>" />
                                <input type="hidden" name="return_to" value="admin" />
                                <select name="user_account_type">
                                <?php foreach ($this->roles as $role) { ?>
                                    <option value="<?php echo (int)$role->rollen_id; ?>"
                                        <?php if ((int)$user->user_account_type === (int)$role->rollen_id) { echo ' selected="selected"'; } ?>>
                                        <?php echo htmlspecialchars($role->rollen_name, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php } ?>
                                </select>
                                <button type="submit">Speichern</button>
                            </form>
                        </td>
                        <td>
                            <form id="account-settings-<?= (int)$user->user_id; ?>" action="<?= Config::get('URL'); ?>admin/actionAccountSettings" method="post">
                                <input type="hidden" name="user_id" value="<?= (int)$user->user_id; ?>" />
                            </form>
                            <input type="number" name="suspension" form="account-settings-<?= (int)$user->user_id; ?>" />
                        </td>
                        <td><input type="checkbox" name="softDelete" form="account-settings-<?= (int)$user->user_id; ?>" <?php if ($user->user_deleted) { ?> checked <?php } ?> /></td>
                        <td><input type="submit" form="account-settings-<?= (int)$user->user_id; ?>" value="Submit" /></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>
