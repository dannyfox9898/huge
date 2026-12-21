<?php

class AdminController extends Controller
{
    /**
     * Construct this object by extending the basic Controller class
     */
    public function __construct()
    {
        parent::__construct();

        // special authentication check for the entire controller: Note the check-ADMIN-authentication!
        // All methods inside this controller are only accessible for admins (= users that have role type 7)
        Auth::checkAdminAuthentication();
    }

    /**
     * This method controls what happens when you move to /admin or /admin/index in your app.
     */
    public function index()
    {
        $this->View->users = UserModel::getAllUsersWithRoles();
        $this->View->roles = UserModel::getAllRoles();
        $this->View->render('admin/index');
    }

    public function updateRole()
    {
        $user_id   = Request::post('user_id');
        $rollen_id = Request::post('user_account_type');

        if (UserModel::updateUserRole($user_id, $rollen_id)) {
            Session::add('feedback_positive', 'Rolle wurde aktualisiert.');
        } else {
            Session::add('feedback_negative', 'Rolle konnte nicht aktualisiert werden.');
        }

        $return_to = Request::post('return_to');
        if ($return_to !== 'profile/index' && $return_to !== 'admin') {
            $return_to = 'admin';
        }

        Redirect::to($return_to);
    }

    public function actionAccountSettings()
    {
        AdminModel::setAccountSuspensionAndDeletionStatus(
            Request::post('suspension'), Request::post('softDelete'), Request::post('user_id')
        );

        Redirect::to("admin");
    }



}
