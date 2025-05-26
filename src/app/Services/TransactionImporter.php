<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\App;     // for App::db()
use App\Helpers\CsvHelper;
use App\Core\DB;      // your DB wrapper

class TransactionImporter
{
    private DB $db;

    /**
     * @param string   $csvPath  Path to the uploaded CSV file
     * @param DB|null  $db       Optional DB wrapper (uses App::db() by default)
     */
    public function __construct(
        private string $csvPath,
        ?DB $db = null
    ) {
        // Use injected DB or fallback to the App singleton
        $this->db = $db ?? App::db();
    }

    /**
     * Parse CSV → truncate table → bulk INSERT inside one transaction.
     */
    public function runImport(): void
    {
        // 1. Parse CSV first
        $rows = CsvHelper::parse($this->csvPath);

        // 2. Truncate (implicit commit happens here)
        $this->db->exec('TRUNCATE TABLE transactions');

        // 3. Now start your own transaction for inserts
        $this->db->beginTransaction();

        $stmt = $this->db->prepare(
            'INSERT IGNORE INTO transactions
                (transaction_date, transaction_check, transaction_description, amount)
            VALUES
                (:date, :check, :desc, :amount)'
        );

        foreach ($rows as $r) {
            $stmt->execute([
                ':date'   => date('Y-m-d', strtotime($r['date'])),
                ':check'  => $r['checkNumber'],
                ':desc'   => $r['description'],
                ':amount' => $r['amount'],
            ]);
        }

        $this->db->commit();
    }
}
