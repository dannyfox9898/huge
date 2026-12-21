<div class="container">
    <h1>ProfileController/index</h1>
    <div class="box">

        <!-- echo out the system feedback (error and success messages) -->
        <?php $this->renderFeedbackMessages(); ?>

        <h3>What happens here ?</h3>
        <div>
            This controller/action/view shows a list of all users in the system. You could use the underlying code to
            build things that use profile information of one or multiple/all users.
        </div>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
            <h3 style="margin: 0;">Users</h3>
            <input
            type="search"
            id="userRoleSearch"
            placeholder="Search by username or role..."
            aria-label="Search by username or role"
            style="padding: 6px 10px; min-width: 240px;"
        />
        </div>
        <div>
            <table class="overview-table" id="profilesTable">
                <thead>
                <tr>
                    <td>Id</td>
                    <td>Avatar</td>
                    <td>Username</td>
                    <td>User's email</td>
                    <td>Role</td>
                    <td>Activated ?</td>
                    <td>Link to user's profile</td>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($this->users as $user) { ?>
                    <tr class="<?= ($user->user_active == 0 ? 'inactive' : 'active'); ?>">
                        <td><?= (int)$user->user_id; ?></td>
                        <td class="avatar">
                            <?php if (isset($user->user_avatar_link)) { ?>
                                <img src="<?= htmlspecialchars($user->user_avatar_link, ENT_QUOTES, 'UTF-8'); ?>" />
                            <?php } ?>
                        </td>
                        <td class="col-username"><?= htmlspecialchars($user->user_name, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?= htmlspecialchars($user->user_email, ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="col-role">
                        <?php if (Session::userIsLoggedIn() && (int)Session::get('user_account_type') === 7) { ?>
                            <form method="post" action="<?php echo Config::get('URL'); ?>admin/updateRole">
                                <input type="hidden" name="user_id" value="<?php echo (int)$user->user_id; ?>" />
                                <input type="hidden" name="return_to" value="profile/index" />
                                <select name="user_account_type">
                                    <?php foreach ($this->roles as $role) { ?>
                                        <option value="<?php echo (int)$role->rollen_id; ?>"
                                        <?php if ((int)$user->user_account_type === (int)$role->rollen_id) { echo ' selected="selected"'; } ?>>
                                        <?php echo htmlspecialchars($role->rollen_name, ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <button type="submit">Submit</button>
                            </form>
                        <?php } else { ?>
                            <?= !empty($user->rollen_name)
                            ? htmlspecialchars($user->rollen_name, ENT_QUOTES, 'UTF-8')
                            : 'Unbekannt'; ?>
                        <?php } ?>
                        </td>
                        <td><?= ($user->user_active == 0 ? 'No' : 'Yes'); ?></td>
                        <td>
                            <a href="<?= Config::get('URL') . 'profile/showProfile/' . (int)$user->user_id; ?>">Profile</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        <script>
            (function () {
            const input = document.getElementById('userRoleSearch');
            const tbody = document.querySelector('#profilesTable tbody');
            if (!input || !tbody) return;

            const rows = Array.from(tbody.querySelectorAll('tr'));

            input.addEventListener('input', function () {
                const query = this.value.trim().toLowerCase();

                rows.forEach(function (row) {
                    const username = (row.querySelector('.col-username')?.textContent || '').toLowerCase();
                    const roleCell = row.querySelector('.col-role');
                    const select = roleCell ? roleCell.querySelector('select') : null;

                    const roleText = select
                        ? (select.options[select.selectedIndex]?.textContent || '')
                        : (roleCell?.textContent || '');

                    const matches = !query || username.includes(query) || roleText.toLowerCase().includes(query);
                row.style.display = matches ? '' : 'none';
                });
            });
        })();
        </script>
        </div>
    </div>
</div>
