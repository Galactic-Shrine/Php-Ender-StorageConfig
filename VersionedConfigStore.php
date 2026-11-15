<?php
declare(strict_types=1);
namespace GalacticShrine\Ender\StorageConfigBridge;

use GalacticShrine\Ender\Config\Storage\ConfigStoreInterface;
use GalacticShrine\Ender\Storage\DocumentCodec;
use GalacticShrine\Ender\Storage\VersionedStoreInterface;

/** One adapter per configuration reader/editor; read before writing. */
final class VersionedConfigStore implements ConfigStoreInterface
{
    private ?int $Revision = null;

    public function __construct(private readonly VersionedStoreInterface $Store, private readonly string $Key)
    {
        DocumentCodec::CheckKey($Key);
    }

    public function read(): array
    {
        $Snapshot = $this->Store->Load($this->Key);
        $this->Revision = $Snapshot['revision'];
        return $Snapshot['data'];
    }

    public function write(array $values): void
    {
        if ($this->Revision === null) { throw new \LogicException('Read configuration before saving it.'); }
        $this->Revision = $this->Store->Save($this->Key, $this->Revision, $values);
    }
}
