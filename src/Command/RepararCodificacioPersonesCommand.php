<?php

declare(strict_types=1);

namespace App\Command;

use Doctrine\DBAL\Connection;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:persones:reparar-codificacio',
    description: 'Repara els textos UTF-32BE de db_persones i els converteix a UTF-8.',
)]
final class RepararCodificacioPersonesCommand extends Command
{
    private const array CAMPS = [
        'nom',
        'cognoms',
        'descripcio',
    ];

    public function __construct(
        private readonly Connection $connection,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption(
            'apply',
            null,
            InputOption::VALUE_NONE,
            'Aplica els canvis a la base de dades.',
        );
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output,
    ): int {
        $io = new SymfonyStyle($input, $output);
        $aplicar = (bool) $input->getOption('apply');

        if (!function_exists('iconv')) {
            $io->error('L’extensió PHP iconv no està disponible.');

            return Command::FAILURE;
        }

        $files = $this->connection->fetchAllAssociative(
            'SELECT id, nom, cognoms, descripcio FROM db_persones',
        );

        $reparacions = [];
        $comptadors = array_fill_keys(self::CAMPS, 0);

        foreach ($files as $fila) {
            $canvis = [];

            foreach (self::CAMPS as $camp) {
                $valor = $fila[$camp] ?? null;

                if (!is_string($valor) || '' === $valor) {
                    continue;
                }

                $convertit = $this->convertirUtf32Be($valor);

                if (null === $convertit) {
                    continue;
                }

                $canvis[$camp] = $convertit;
                ++$comptadors[$camp];
            }

            if ([] !== $canvis) {
                $reparacions[] = [
                    'id' => $fila['id'],
                    'canvis' => $canvis,
                ];
            }
        }

        $io->title('Reparació de la codificació de db_persones');

        $io->table(
            ['Camp', 'Registres afectats'],
            [
                ['nom', (string) $comptadors['nom']],
                ['cognoms', (string) $comptadors['cognoms']],
                ['descripcio', (string) $comptadors['descripcio']],
            ],
        );

        $io->text(sprintf(
            'Persones amb algun camp afectat: %d',
            count($reparacions),
        ));

        $io->section('Mostra de les conversions');

        foreach (array_slice($reparacions, 0, 5) as $reparacio) {
            $id = bin2hex($reparacio['id']);

            $io->text(sprintf('ID: %s', $id));

            foreach ($reparacio['canvis'] as $camp => $valor) {
                $io->text(sprintf(
                    '  %s: %s',
                    $camp,
                    mb_substr($valor, 0, 150),
                ));
            }
        }

        if (!$aplicar) {
            $io->warning(
                'Simulació: no s’ha modificat cap registre. '
                .'Executa el comandament amb --apply per aplicar els canvis.',
            );

            return Command::SUCCESS;
        }

        $this->connection->beginTransaction();

        try {
            foreach ($reparacions as $reparacio) {
                $assignacions = [];
                $parametres = [];

                foreach ($reparacio['canvis'] as $camp => $valor) {
                    $assignacions[] = sprintf('%s = ?', $camp);
                    $parametres[] = $valor;
                }

                $parametres[] = $reparacio['id'];

                $this->connection->executeStatement(
                    sprintf(
                        'UPDATE db_persones SET %s WHERE id = ?',
                        implode(', ', $assignacions),
                    ),
                    $parametres,
                );
            }

            $this->connection->commit();
        } catch (\Throwable $exception) {
            $this->connection->rollBack();

            $io->error(
                'La reparació ha fallat. S’ha fet rollback de la transacció.',
            );

            throw $exception;
        }

        $io->success(sprintf(
            'S’han reparat %d persones correctament.',
            count($reparacions),
        ));

        return Command::SUCCESS;
    }

    private function convertirUtf32Be(string $valor): ?string
    {
        if (
            '' === $valor
            || 0 !== strlen($valor) % 4
            || 1 !== preg_match('/\A(?:\x00\x00[\x00-\xFF]{2})+\z/s', $valor)
        ) {
            return null;
        }

        $convertit = @iconv('UTF-32BE', 'UTF-8', $valor);

        if (false === $convertit || str_contains($convertit, "\0")) {
            return null;
        }

        $original = @iconv('UTF-8', 'UTF-32BE', $convertit);

        if (false === $original || $original !== $valor) {
            return null;
        }

        return $convertit;
    }
}
