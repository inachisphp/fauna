<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260526000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create Fauna plugin schema tables and relations';
    }

    public function up(Schema $schema): void
    {
        $country = $schema->createTable('fauna_country');
        $country->addColumn('id', 'uuid')->setNotnull(true);
        $country->addColumn('name', 'string')->setLength(100)->setNotnull(true);
        $country->addColumn('code', 'string')->setLength(2)->setNotnull(true);
        $country->setPrimaryKey(['id']);
        $country->addUniqueIndex(['code']);

        $taxonomy = $schema->createTable('fauna_taxonomy');
        $taxonomy->addColumn('id', 'uuid')->setNotnull(true);
        $taxonomy->addColumn('name', 'string')->setLength(100)->setNotnull(true);
        $taxonomy->addColumn('type', 'string')->setLength(10)->setNotnull(true);
        $taxonomy->addColumn('common', 'string')->setLength(100)->setNotnull(false);
        $taxonomy->addColumn('accepted', 'boolean')->setNotnull(true)->setDefault(true);
        $taxonomy->addColumn('canonical_name', 'string')->setLength(100)->setNotnull(false);
        $taxonomy->addColumn('external_id', 'integer')->setNotnull(false);
        $taxonomy->addColumn('parent_id', 'uuid')->setNotnull(false);
        $taxonomy->setPrimaryKey(['id']);
        $taxonomy->addUniqueIndex(['external_id']);
        $taxonomy->addIndex(['external_id']);
        $taxonomy->addIndex(['parent_id']);
        $taxonomy->addIndex(['type']);
        $taxonomy->addForeignKeyConstraint('fauna_taxonomy', ['parent_id'], ['id'], ['onDelete' => 'SET NULL']);

        $species = $schema->createTable('fauna_species');
        $species->addColumn('id', 'uuid')->setNotnull(true);
        $species->addColumn('name', 'string')->setLength(255)->setNotnull(true);
        $species->addColumn('latin', 'string')->setLength(255)->setNotnull(true);
        $species->addColumn('iucn', 'string')->setLength(2)->setNotnull(false);
        $species->addColumn('description', 'text')->setNotnull(false);
        $species->addColumn('genus_id', 'uuid')->setNotnull(false);
        $species->addColumn('external_id', 'integer')->setNotnull(false);
        $species->addColumn('date_added', 'datetime_immutable')->setNotnull(true);
        $species->addColumn('date_updated', 'datetime_immutable')->setNotnull(true);
        $species->setPrimaryKey(['id']);
        $species->addUniqueIndex(['latin']);
        $species->addUniqueIndex(['external_id']);
        $species->addForeignKeyConstraint('fauna_taxonomy', ['genus_id'], ['id'], ['onDelete' => 'SET NULL']);

        $speciesImage = $schema->createTable('fauna_species_image');
        $speciesImage->addColumn('id', 'uuid')->setNotnull(true);
        $speciesImage->addColumn('species_id', 'uuid')->setNotnull(false);
        $speciesImage->addColumn('url', 'string')->setLength(512)->setNotnull(true);
        $speciesImage->addColumn('author', 'string')->setLength(255)->setNotnull(false);
        $speciesImage->setPrimaryKey(['id']);
        $speciesImage->addForeignKeyConstraint('fauna_species', ['species_id'], ['id'], ['onDelete' => 'CASCADE']);

        $featured = $schema->createTable('fauna_featured_species');
        $featured->addColumn('id', 'uuid')->setNotnull(true);
        $featured->addColumn('species_id', 'uuid')->setNotnull(false);
        $featured->addColumn('title', 'string')->setLength(255)->setNotnull(true);
        $featured->addColumn('image_link', 'string')->setLength(512)->setNotnull(false);
        $featured->addColumn('description', 'text')->setNotnull(false);
        $featured->addColumn('date_added', 'datetime_immutable')->setNotnull(true);
        $featured->addColumn('schedule_start_date', 'datetime_immutable')->setNotnull(false);
        $featured->addColumn('schedule_end_date', 'datetime_immutable')->setNotnull(false);
        $featured->addColumn('is_live', 'boolean')->setNotnull(true)->setDefault(false);
        $featured->setPrimaryKey(['id']);
        $featured->addForeignKeyConstraint('fauna_species', ['species_id'], ['id'], ['onDelete' => 'CASCADE']);

        $trip = $schema->createTable('fauna_trip');
        $trip->addColumn('id', 'uuid')->setNotnull(true);
        $trip->addColumn('user_id', 'uuid')->setNotnull(false);
        $trip->addColumn('name', 'string')->setLength(255)->setNotnull(true);
        $trip->addColumn('start_date', 'datetime_immutable')->setNotnull(false);
        $trip->addColumn('end_date', 'datetime_immutable')->setNotnull(false);
        $trip->addColumn('location', 'string')->setLength(255)->setNotnull(false);
        $trip->setPrimaryKey(['id']);

        $sighting = $schema->createTable('fauna_sighting');
        $sighting->addColumn('id', 'uuid')->setNotnull(true);
        $sighting->addColumn('user_id', 'uuid')->setNotnull(false);
        $sighting->addColumn('trip_id', 'uuid')->setNotnull(false);
        $sighting->addColumn('species_id', 'uuid')->setNotnull(false);
        $sighting->addColumn('country_id', 'uuid')->setNotnull(false);
        $sighting->addColumn('location', 'string')->setLength(255)->setNotnull(false);
        $sighting->addColumn('latitude', 'float')->setNotnull(false);
        $sighting->addColumn('longitude', 'float')->setNotnull(false);
        $sighting->addColumn('notes', 'text')->setNotnull(false);
        $sighting->addColumn('count', 'integer')->setNotnull(true)->setDefault(1);
        $sighting->addColumn('photograph', 'string')->setLength(512)->setNotnull(false);
        $sighting->addColumn('date', 'datetime_immutable')->setNotnull(true);
        $sighting->setPrimaryKey(['id']);
        $sighting->addForeignKeyConstraint('fauna_trip', ['trip_id'], ['id'], ['onDelete' => 'SET NULL']);
        $sighting->addForeignKeyConstraint('fauna_species', ['species_id'], ['id'], ['onDelete' => 'CASCADE']);
        $sighting->addForeignKeyConstraint('fauna_country', ['country_id'], ['id'], ['onDelete' => 'SET NULL']);

        $speciesCountries = $schema->createTable('fauna_species_to_country');
        $speciesCountries->addColumn('species_id', 'uuid')->setNotnull(true);
        $speciesCountries->addColumn('country_id', 'uuid')->setNotnull(true);
        $speciesCountries->setPrimaryKey(['species_id', 'country_id']);
        $speciesCountries->addForeignKeyConstraint('fauna_species', ['species_id'], ['id'], ['onDelete' => 'CASCADE']);
        $speciesCountries->addForeignKeyConstraint('fauna_country', ['country_id'], ['id'], ['onDelete' => 'CASCADE']);
    }

    public function down(Schema $schema): void
    {
        $schema->dropTable('fauna_species_to_country');
        $schema->dropTable('fauna_sighting');
        $schema->dropTable('fauna_trip');
        $schema->dropTable('fauna_featured_species');
        $schema->dropTable('fauna_species_image');
        $schema->dropTable('fauna_species');
        $schema->dropTable('fauna_taxonomy');
        $schema->dropTable('fauna_country');
    }
}
