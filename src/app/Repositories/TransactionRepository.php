<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\App;
use App\Core\DB;

class TransactionRepository
{
    private DB $db;

    public function __construct(?DB $db = null)
    {
        // Inject or use the singleton from App
        $this->db = $db ?? App::db();
    }

    /**
     * @return array<int, array<string,mixed>>
     */
    public function fetchAll(): array
    {
        $sql = <<<SQL
        SELECT
            transaction_date       AS date,
            transaction_check      AS checkNumber,
            transaction_description AS description,
            amount
        FROM transactions
        ORDER BY transaction_date DESC
        SQL;

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

}
