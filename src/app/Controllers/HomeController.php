<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Services\TransactionImporter;
use App\Repositories\TransactionRepository;
use App\Helpers\TotalsCalculator;

class HomeController
{
    /**
     * Show the upload form.
     */
    public function index(): View
    {
        // Render the views/index.php template
        return View::make('index');
    }

    /**
     * Handle CSV upload, import into DB, then redirect to listing.
     */
    public function uploadTransactionsFile(): void
    {
        $tempPath = $_FILES['csv_file']['tmp_name'];
        $originalName = $_FILES['csv_file']['name'];
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if ($ext !== 'csv') {
            http_response_code(415);
            echo 'Only .csv files are allowed.';
            exit;
        }

        // 1. Compute hash of uploaded file
        $fileHash = hash_file('sha1', $tempPath);

        // 2. Check if this hash is already in the DB (new file_uploads table)
        $db = \App\Core\App::db();
        $stmt = $db->prepare('SELECT COUNT(*) FROM file_uploads WHERE hash = ?');
        $stmt->execute([$fileHash]);
        if ($stmt->fetchColumn() > 0) {
            echo 'This file has already been uploaded and imported.';
            exit;
        }

        // 3. Move the uploaded file
        $dest = STORAGE_PATH . DIRECTORY_SEPARATOR . uniqid('tximport_', true) . '.csv';
        move_uploaded_file($tempPath, $dest);

        // 4. Import transactions
        $importer = new TransactionImporter($dest);
        $importer->runImport();

        // 5. Record the file hash
        $db->prepare('INSERT INTO file_uploads (hash, filename) VALUES (?, ?)')
            ->execute([$fileHash, basename($dest)]);

        header('Location: /transactions');
        exit;
    }
    /**
     * Display all transactions from the database.
     */
    public function showTransactions(): View
    {
        // Repository handles all DB reads
        $repo   = new TransactionRepository();
        $transactions   = $repo->fetchAll();            // SELECT * FROM transactions
        $totals = TotalsCalculator::fromRows($transactions); // Sum income/expense/net

        // Render views/transactions.php with the data
        return View::make('transactions', [
            'transactions' => $transactions,
            'totals'       => $totals,
        ]);
    }
}
