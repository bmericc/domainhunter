<?php

declare(strict_types=1);

namespace App\Command;

use App\Service\SelfUpdater;
use RuntimeException;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'self-update', description: 'Update dh.phar to the latest GitHub release')]
class SelfUpdateCommand extends Command
{
    public function __construct(private readonly SelfUpdater $updater)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('check', null, InputOption::VALUE_NONE, 'Only report whether a newer version exists');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io      = new SymfonyStyle($input, $output);
        $current = $this->getApplication()->getVersion();

        try {
            $release = $this->updater->latestRelease();

            if (!version_compare($release['version'], $current, '>')) {
                $io->success("Domain Hunter $current is up to date.");
                return Command::SUCCESS;
            }

            if ($input->getOption('check')) {
                $io->text("New version available: {$release['version']} (current: $current)");
                return Command::SUCCESS;
            }

            $target = \Phar::running(false);
            if ($target === '') {
                $io->error('self-update only works with dh.phar. For a source checkout use git pull && composer install.');
                return Command::FAILURE;
            }

            $io->text("Updating $current → {$release['version']} …");
            $this->updater->install($release, (string) realpath($target));
        } catch (RuntimeException $e) {
            $io->error($e->getMessage());
            return Command::FAILURE;
        }

        // PHAR artık değişti: yeni sınıf yükletecek çıktı biçimleri kullanılmaz
        $output->writeln("<info>Updated to {$release['version']}.</info>");

        return Command::SUCCESS;
    }
}
