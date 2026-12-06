<?php

namespace App\Models;

use PDO;
use App\Core\Database;

// User Model - Handles user data retrieval and authentication.
class User
{
    private PDO $db;

    public function __construct()
    {
        $config = require __DIR__ . '/../../config/config.php';

        $this->db = Database::connection($config['db']);
    }

    /**
     * Find a user by email and retrieve their active research-period assignment.
     *
     * Coordinators do not require a research-period assignment.
     * Students and supervisors must have an active-period assignment.
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                u.user_id,
                u.full_name,
                u.email,
                u.password_hash,
                u.role,
                u.is_active,

                rp.period_id AS active_period_id,

                rpu.user_id AS assigned_user_id,
                rpu.role AS assigned_role,
                rpu.is_eligible AS period_is_eligible,
                rpu.is_active AS period_is_active

            FROM users u

            LEFT JOIN research_periods rp
                ON rp.is_active = 1

            LEFT JOIN research_period_users rpu
                ON rpu.user_id = u.user_id
                AND rpu.period_id = rp.period_id
                AND rpu.role = u.role
                AND rpu.is_active = 1

            WHERE u.email = ?

            LIMIT 1
        ");

        $stmt->execute([$email]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: null;
    }

    /**
     * Find a user by their ID.
     */
    public function findById(int $userId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                user_id,
                full_name,
                email,
                role
            FROM users
            WHERE user_id = ?
            LIMIT 1
        ");

        $stmt->execute([$userId]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: null;
    }

    /**
     * Get all active supervisors for the directory.
     */
    public function getAllSupervisors(): array
    {
        $stmt = $this->db->prepare("
            SELECT
                u.user_id,
                u.full_name,
                u.email,
                u.department,
                u.registration_no,
                COUNT(p.project_id) AS active_students,
                COALESCE(sp.max_slots, 5) AS max_slots,
                sp.education,
                sp.research_interests,
                sp.supervision_conditions,
                sp.google_scholar,
                sp.research_gate,
                sp.orcid,
                sp.linkedin

            FROM users u

            LEFT JOIN projects p
                ON u.user_id = p.supervisor_id
                AND p.is_deleted = 0

            LEFT JOIN supervisor_profiles sp
                ON u.user_id = sp.user_id

            WHERE u.role = 'SUPERVISOR'
                AND u.is_active = 1

            GROUP BY u.user_id

            ORDER BY u.full_name ASC
        ");

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Find user details required for password change.
     */
    public function findByIdForPasswordChange(int $userId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                user_id,
                password_hash,
                is_active
            FROM users
            WHERE user_id = ?
            LIMIT 1
        ");

        $stmt->execute([$userId]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: null;
    }

    /**
     * Update a user's password hash.
     */
    public function updatePassword(int $userId, string $passwordHash): bool
    {
        $stmt = $this->db->prepare("
            UPDATE users
            SET password_hash = ?
            WHERE user_id = ?
            LIMIT 1
        ");

        return $stmt->execute([$passwordHash, $userId]);
    }
}
