# ender/storage-config

Optional adapter from `ender/storage` to `ender/config`. The core configuration package does not require this bridge.

```php
use GalacticShrine\Ender\Config\ConfigRepository;
use GalacticShrine\Ender\Storage\JsonStore;
use GalacticShrine\Ender\StorageConfigBridge\VersionedConfigStore;

$Storage = new JsonStore($ProjectRoot . '/var/state');
$Adapter = new VersionedConfigStore($Storage, 'app.settings');
$Config = new ConfigRepository();
$Config->load($Adapter); // Required before save, including for a new key.
$Config->set('app.locale', 'fr');
$Config->save($Adapter);
```

Use a separate adapter per reader/editor. It remembers the revision read and only advances it after a successful save. A competing write throws `GalacticShrine\Ender\Storage\Exception\StorageConflictException`; reload and reconcile changes before retrying. The same adapter accepts JSON, YAML, SQLite or MySQL without changing ConfigRepository. The host must authorize configuration changes.
