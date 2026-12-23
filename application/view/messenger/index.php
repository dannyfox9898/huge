<div class="container">
    <h1>MessengerController/index</h1>
    <div class="box">

        <!-- echo out the system feedback (error and success messages) -->
        <?php $this->renderFeedbackMessages(); ?>


        <div>
            <table class="overview-table" id="profilesTable">
    <thead>
        <tr>
            <th>Id</th>
            <th>Avatar</th>
            <th>Username</th>

        </tr>
    </thead>
    <tbody>
        <?php foreach ($this->users as $user) {
        ?>
            <tr class="<?= ($user->user_active == 0 ? 'inactive' : 'active'); ?>">
                <td><?= (int)$user->user_id; ?></td>
                <td class="avatar">
                    <?php if (isset($user->user_avatar_link)) { ?>
                        <img src="<?= htmlspecialchars($user->user_avatar_link, ENT_QUOTES, 'UTF-8'); ?>" />
                    <?php } ?>
                </td>
                <td>
                <a href="<?= Config::get('URL') . 'messenger/showChat/' . (int)$user->user_id; ?>">showChat</a>
                <?= htmlspecialchars($user->user_name, ENT_QUOTES, 'UTF-8'); ?>
                </a>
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
            { orderable: false, searchable: false, targets: [1, 2] }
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
