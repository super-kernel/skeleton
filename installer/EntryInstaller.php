<?php

declare(strict_types=1);

namespace SuperKernel\Skeleton;

use Composer\Json\JsonFile;
use Composer\Json\JsonManipulator;
use Composer\Script\Event;
use Composer\Util\Filesystem;
use RuntimeException;

use function chmod;
use function dirname;
use function file_get_contents;
use function file_put_contents;
use function is_array;
use function is_dir;
use function mkdir;
use function realpath;
use function sprintf;

/**
 * Offers the bootstrap entry when Composer creates a project from the template, then removes itself from the project.
 *
 * SKERNEL writes the entry of a project itself when it builds, runs, or packages the project, so a project needs no
 * entry script, and the template creates one only when the developer asks for it; Composer without interaction
 * answers no. Composer runs this class with the PHP that runs Composer, which may be older than the project's, so the
 * class keeps to the syntax of PHP 7.2.
 */
final class EntryInstaller
{
    /** The autoload prefix of the installer in the template's manifest */
    private const PREFIX = 'SuperKernel\\Skeleton\\';

    /** The script that Composer runs after creating the project */
    private const SCRIPT = 'post-create-project-cmd';

    /** The entry script, relative to the project directory */
    private const ENTRY = 'bin/bootstrap.php';

    /** The permissions of the entry script, 0755 written in decimal, as PHP 7.2 knows no 0o prefix */
    private const ENTRY_MODE = 493;

    /** The contents of the entry script */
    private const ENTRY_CONTENTS = "#!/usr/bin/env php\n"
        . "<?php\n"
        . "\n"
        . "declare(strict_types=1);\n"
        . "\n"
        . "use SuperKernel\\Context\\ApplicationContext;\n"
        . "use SuperKernel\\Contract\\ApplicationInterface;\n"
        . "\n"
        . "require dirname(__DIR__) . '/vendor/autoload.php';\n"
        . "\n"
        . "// Isolate startup in an immediately invoked static closure; never requires the flow to exit or throw.\n"
        . "(static fn(): never => ApplicationContext::getContainer()->get(ApplicationInterface::class)->run())();\n";

    /** @var string The manifest of the created project */
    private $manifest;

    private function __construct(string $manifest)
    {
        $this->manifest = $manifest;
    }

    /**
     * Asks whether to create the entry, creates it when the answer is yes, and removes the installer.
     *
     * @throws RuntimeException When the entry, the manifest, or the installer cannot be written or removed
     */
    public static function offer(Event $event): void
    {
        $manifest = realpath($event->getComposer()->getConfig()->getConfigSource()->getName());

        if (false === $manifest) {
            throw new RuntimeException('Unable to locate the composer.json of the created project.');
        }

        $installer = new self($manifest);
        $io = $event->getIO();

        $io->write([
            '',
            'SKERNEL writes the entry of this project itself when it builds, runs, or packages the project, so a project',
            'that is built and started with SKERNEL needs no entry script.',
        ]);

        $question = sprintf('Create the bootstrap entry %s anyway? [<comment>y,N</comment>] ', self::ENTRY);

        if ($io->askConfirmation($question, false)) {
            $installer->createEntry();
            $io->write(sprintf('<info>Created %s.</info>', self::ENTRY));
        }

        $installer->removeInstaller();
    }

    /** @throws RuntimeException When the entry cannot be written */
    private function createEntry(): void
    {
        $entry = dirname($this->manifest) . '/' . self::ENTRY;
        $directory = dirname($entry);

        if (!is_dir($directory) && !mkdir($directory) && !is_dir($directory)) {
            throw new RuntimeException(sprintf('Unable to create the directory %s.', $directory));
        }

        if (false === file_put_contents($entry, self::ENTRY_CONTENTS) || !chmod($entry, self::ENTRY_MODE)) {
            throw new RuntimeException(sprintf('Unable to write %s.', $entry));
        }
    }

    /**
     * Removes the script and the autoload prefix from the manifest, then the installer's directory.
     *
     * Neither is part of the lock's content hash, so the lock stays valid. The autoloader that Composer generated
     * still lists the installer until it is generated again, as every build does; nothing loads it.
     *
     * @throws RuntimeException When the manifest cannot be read or written, or the installer cannot be removed
     */
    private function removeInstaller(): void
    {
        $contents = file_get_contents($this->manifest);

        if (false === $contents) {
            throw new RuntimeException(sprintf('Unable to read %s.', $this->manifest));
        }

        $decoded = JsonFile::parseJson($contents, $this->manifest);
        $prefixes = isset($decoded['autoload']['psr-4']) && is_array($decoded['autoload']['psr-4'])
            ? $decoded['autoload']['psr-4']
            : [];
        $directory = $prefixes[self::PREFIX] ?? null;
        unset($prefixes[self::PREFIX]);

        $manipulator = new JsonManipulator($contents);
        $updated = $manipulator->removeSubNode('scripts', self::SCRIPT)
            && ([] === $prefixes
                ? $manipulator->removeSubNode('autoload', 'psr-4')
                : $manipulator->addSubNode('autoload', 'psr-4', $prefixes));

        if (!$updated || false === file_put_contents($this->manifest, $manipulator->getContents())) {
            throw new RuntimeException(sprintf('Unable to remove the installer from %s.', $this->manifest));
        }

        if (null === $directory) {
            return;
        }

        $filesystem = new Filesystem();

        if (!$filesystem->removeDirectory(dirname($this->manifest) . '/' . $directory)) {
            throw new RuntimeException(sprintf('Unable to remove the installer directory %s.', $directory));
        }
    }
}
