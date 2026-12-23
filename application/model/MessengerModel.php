<?php

/**
 * Class UserRoleModel
 *
 * This class contains everything that is related to up- and downgrading accounts.
 */
class MessengerModel
{
    /**
     * Upgrades / downgrades the user's account. Currently it's just the field user_account_type in the database that
     * can be 1 or 2 (maybe "basic" or "premium"). Put some more complex stuff in here, maybe a pay-process or whatever
     * you like.
     *
     * @param $type
     *
     * @return bool
     */

    public static function sendMessage($sender_id, $receiver_id, $message)
    {
        if (!$message || strlen($message) == 0) {
            Session::add('message_negative', Text::get('MESSAGE_CREATION_FAILED'));
            return false;
        }

        $database = DatabaseFactory::getFactory()->getConnection();

        $sql = "INSERT INTO messenger (sender_id, receiver_id, message) VALUES (:sender_id, :receiver_id, :message)";

        $query = $database->prepare($sql);

        $query->execute([
        ':sender_id' => $sender_id, 
        ':receiver_id' => $receiver_id,
        ':message' => $message,
        ]);

        if ($success) {
        Session::add('message_positive', Text::get('MESSAGE_CREATION_SUCCESSFUL'));
        return true;
        }

        Session::add('message_negative', Text::get('MESSAGE_CREATION_FAILED'));
        return false;
    }

        public static function getMessages($user1, $user2)
    {

        $database = DatabaseFactory::getFactory()->getConnection();

        $sql = "SELECT * FROM messenger WHERE (sender_id = :user1 AND receiver_id = :user2) 
        OR (sender_id = :user2 AND receiver_id = :user1)
        ORDER BY message_id ASC";

        $query = $database->prepare($sql);

        $query->execute([
        ':user1' => $user1, 
        ':user2' => $user2,
        ]);

        return $query->fetchAll();

    }

}
