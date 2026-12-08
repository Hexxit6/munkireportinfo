<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Capsule\Manager as Capsule;

class MunkireportinfoMaskPassphrase extends Migration
{
    private $tableName = 'munkireportinfo';

    public function up()
    {
        $capsule = new Capsule();

        // Remove client passphrases stored by earlier versions
        $capsule::table($this->tableName)
            ->where('passphrase', '<>', '')
            ->update(['passphrase' => '********']);
    }

    public function down()
    {
        // The original passphrases cannot be restored
    }
}
