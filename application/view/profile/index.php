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
        <div>
            <table class="overview-table" id="profilesTable">
    <thead>
        <tr>
            <th>Id</th>
            <th>Avatar</th>
            <th>Username</th>
            <th>User's email</th>
            <th>Role</th>
            <th>Activated ?</th>
            <th>Link to user's profile</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($this->users as $user) {
            $roleName = !empty($user->rollen_name)
                ? htmlspecialchars($user->rollen_name, ENT_QUOTES, 'UTF-8')
                : 'Unbekannt';
        ?>
            <tr class="<?= ($user->user_active == 0 ? 'inactive' : 'active'); ?>">
                <td><?= (int)$user->user_id; ?></td>
                <td class="avatar">
                    <?php if (isset($user->user_avatar_link)) { ?>
                        <img src="<?= htmlspecialchars($user->user_avatar_link, ENT_QUOTES, 'UTF-8'); ?>" />
                    <?php } ?>
                </td>
                <td><?= htmlspecialchars($user->user_name, ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?= htmlspecialchars($user->user_email, ENT_QUOTES, 'UTF-8'); ?></td>
                <td data-search="<?= $roleName; ?>" data-order="<?= $roleName; ?>">
                    <?php if (Session::userIsLoggedIn() && (int)Session::get('user_account_type') === 7) { ?>
                        <form method="post" action="<?= Config::get('URL'); ?>admin/updateRole" style="display:inline-flex; gap:6px; align-items:center; margin:0; white-space:nowrap;">
                            <input type="hidden" name="user_id" value="<?= (int)$user->user_id; ?>" />
                            <input type="hidden" name="return_to" value="profile/index" />
                            <select name="user_account_type">
                                <?php foreach ($this->roles as $role) { ?>
                                    <option value="<?= (int)$role->rollen_id; ?>"
                                        <?= ((int)$user->user_account_type === (int)$role->rollen_id) ? 'selected="selected"' : ''; ?>>
                                        <?= htmlspecialchars($role->rollen_name, ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php } ?>
                            </select>
                            <button type="submit">Submit</button>
                        </form>
                    <?php } else { ?>
                        <?= $roleName; ?>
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
$(document).ready(function () {
    $('#profilesTable').DataTable({
        pageLength: 25,
        order: [[0, 'asc']],
        columnDefs: [
            { orderable: false, searchable: false, targets: [1, 6] } 
        ],
        language: {
            search: 'Suche:',
            lengthMenu: '_MENU_ Einträge anzeigen',
            info: '_START_ bis _END_ von _TOTAL_ Einträgen',
            infoEmpty: '0 Einträge',
            zeroRecords: 'Keine passenden Benutzer gefunden',
            paginate: {
                previous: 'Zurück',
                next: 'Weiter'
            }
        }
    });
});
</script>

        </div>
    </div>
</div>
