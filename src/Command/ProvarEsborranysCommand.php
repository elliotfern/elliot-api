<?php

declare(strict_types=1);

namespace App\Command;

use App\Domain\Correu\Repository\EsborranyRepositoryInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use App\Domain\Correu\Entity\Esborrany;
use App\Domain\Correu\ValueObject\AdrecaCorreu;

#[AsCommand(
    name: 'app:provar-esborranys',
    description: 'Comprova la lectura dels esborranys IMAP.',
)]
final class ProvarEsborranysCommand extends Command
{
    public function __construct(
        private readonly EsborranyRepositoryInterface $repository,
    ) {
        parent::__construct();
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output,
    ): int {
        $io = new SymfonyStyle($input, $output);

        try {

            $nouEsborrany = new Esborrany(
                id: null,
                destinataris: [
                    new AdrecaCorreu('elliot@hispantic.com'),
                ],
                assumpte: '__TEST_API_CORREU__',
                contingutText: 'Aquest és un esborrany de prova.',
                contingutHtml: '<p>Aquest és un esborrany de prova.</p>',
            );

            $id = $this->repository->guardar($nouEsborrany);

            $io->success(sprintf(
                'Borrador de prueba guardado. UID: %d',
                $id->uid
            ));

            $esborranys = $this->repository->llistar();

            $io->success(
                sprintf('Borradores encontrados: %d', count($esborranys))
            );

            foreach ($esborranys as $esborrany) {
                $io->section($esborrany->assumpte ?: '(Sin asunto)');

                $io->definitionList(
                    ['UID' => $esborrany->id?->uid],
                    ['UIDVALIDITY' => $esborrany->id?->uidValidity],
                    ['Destinatarios' => count($esborrany->destinataris)],
                    ['Texto' => strlen($esborrany->contingutText ?? '') . ' caracteres'],
                    ['HTML' => strlen($esborrany->contingutHtml ?? '') . ' caracteres'],
                );

                if ($esborrany->id === null) {
                    throw new \UnexpectedValueException(
                        'El borrador recuperado no tiene identificador IMAP.'
                    );
                }

                $esborranyObtingut = $this->repository->obtenir(
                    $esborrany->id
                );

                if ($esborranyObtingut === null) {
                    throw new \RuntimeException(
                        'No se ha podido recuperar el borrador individualmente.'
                    );
                }
            }

            return Command::SUCCESS;
        } catch (\Throwable $exception) {
            $io->error($exception->getMessage());

            return Command::FAILURE;
        }
    }
}
