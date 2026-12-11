<?php
declare(strict_types=1);

namespace flight\commands;

use app\models\TrashModel;
use PDO;
use RuntimeException;

class PurgeTrashCommand extends AbstractBaseCommand
{
    public function __construct(array $config)
    {
        parent::__construct(
            'corbeille:purger',
            'Supprime définitivement les éléments de corbeille âgés de 30 jours.',
            $config
        );
    }

    public function execute()
    {
        $databasePath = $this->config['database']['file_path'] ?? null;
        if (!is_string($databasePath) || $databasePath === '') {
            throw new RuntimeException('Le chemin de la base SQLite est absent de la configuration.');
        }

        $pdo = new PDO('sqlite:' . $databasePath);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec('PRAGMA foreign_keys = ON');

        $result = (new TrashModel($pdo))->purgeExpired();
        $io = $this->app()->io();
        $io->info($result['deleted'] . ' élément(s) supprimé(s) définitivement.');

        foreach ($result['blocked'] as $blocked) {
            fwrite(
                STDERR,
                sprintf(
                    "Purge bloquée pour %s #%d : %s\n",
                    $blocked['entity_type'],
                    $blocked['record_id'],
                    $blocked['reason']
                )
            );
        }

        if ($result['blocked'] !== []) {
            throw new RuntimeException('Certains éléments expirés nécessitent une intervention.');
        }

        $io->ok('Purge terminée sans élément bloqué.', true);
    }
}
