<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateCities extends BaseMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/4/en/migrations.html#the-change-method
     * @return void
     */
    public function change()
{
    $table = $this->table('cities');
    $table->addColumn('name', 'string', ['limit' => 255])
          ->addColumn('country', 'string', ['limit' => 255])
          ->addColumn('created', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
          ->addColumn('modified', 'datetime', ['null' => true])
          ->create();
}

}
