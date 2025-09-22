<?php declare(strict_types=1);

namespace App\Command;

use DkimLib\CheckDKIM;
use DkimLib\StatusCode;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Exception\RuntimeException;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[AsCommand(
    name: 'app:dkim:check-signature',
    description: 'Check DKIM signature in a raw email',
)]
class CheckDKIMSignature extends Command
{
    public function __construct(
        private readonly CheckDKIM $checkDKIM,
        #[Autowire(param: 'kernel.project_dir')]
        private readonly string $root,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('path', InputArgument::REQUIRED, 'Relative path to the RFC822 email file (from project root)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $file = $input->getArgument('path');
        if (!\is_string($file)) {
            throw new RuntimeException('Wrong input');
        }
        $path = \sprintf('%s/%s', \rtrim($this->root, '/'), \ltrim($file, '/'));
        if (!\is_file($path) || !\is_readable($path)) {
            throw new RuntimeException(\sprintf('File `%s` does not exist or not readable', $path));
        }
        $content = \file_get_contents($path);

        try {
            $result = $this->checkDKIM->validate($content);
        } catch (\Throwable $e) {
            throw new RuntimeException($e->getMessage(), previous: $e);
        }

        $method = $result === 0 ? 'success' : 'error';
        $io->{$method}(StatusCode::getDescription(StatusCode::from($result)));

        return $result;
    }
}
