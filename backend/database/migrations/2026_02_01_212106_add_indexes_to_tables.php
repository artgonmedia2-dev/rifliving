<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Index pour users
        Schema::table('users', function (Blueprint $table) {
            $this->createIndexIfNotExists($table, 'users', 'role', 'users_role_index');
            $this->createIndexIfNotExists($table, 'users', 'is_verified', 'users_is_verified_index');
            $this->createCompositeIndexIfNotExists($table, 'users', ['role', 'is_verified'], 'users_role_is_verified_index');
        });

        // Index pour listings
        Schema::table('listings', function (Blueprint $table) {
            $this->createIndexIfNotExists($table, 'listings', 'status', 'listings_status_index');
            $this->createIndexIfNotExists($table, 'listings', 'type', 'listings_type_index');
            $this->createIndexIfNotExists($table, 'listings', 'city', 'listings_city_index');
            $this->createIndexIfNotExists($table, 'listings', 'is_featured', 'listings_is_featured_index');
            $this->createCompositeIndexIfNotExists($table, 'listings', ['user_id', 'status'], 'listings_user_id_status_index');
            $this->createIndexIfNotExists($table, 'listings', 'created_at', 'listings_created_at_index');
            $this->createCompositeIndexIfNotExists($table, 'listings', ['status', 'type', 'city'], 'listings_search_idx');
        });

        // Index pour bookings
        Schema::table('bookings', function (Blueprint $table) {
            $this->createIndexIfNotExists($table, 'bookings', 'status', 'bookings_status_index');
            $this->createIndexIfNotExists($table, 'bookings', 'requested_date', 'bookings_requested_date_index');
            $this->createCompositeIndexIfNotExists($table, 'bookings', ['listing_id', 'status'], 'bookings_listing_id_status_index');
            $this->createCompositeIndexIfNotExists($table, 'bookings', ['client_id', 'status'], 'bookings_client_id_status_index');
            $this->createIndexIfNotExists($table, 'bookings', 'created_at', 'bookings_created_at_index');
        });

        // Index pour messages (si la table existe)
        if (Schema::hasTable('messages')) {
            Schema::table('messages', function (Blueprint $table) {
                $this->createCompositeIndexIfNotExists($table, 'messages', ['sender_id', 'receiver_id'], 'messages_sender_id_receiver_id_index');
                $this->createCompositeIndexIfNotExists($table, 'messages', ['receiver_id', 'is_read'], 'messages_receiver_id_is_read_index');
                $this->createIndexIfNotExists($table, 'messages', 'created_at', 'messages_created_at_index');
            });
        }

        // Index pour subscriptions (si la table existe)
        if (Schema::hasTable('subscriptions')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $this->createCompositeIndexIfNotExists($table, 'subscriptions', ['user_id', 'status'], 'subscriptions_user_id_status_index');
                $this->createIndexIfNotExists($table, 'subscriptions', 'status', 'subscriptions_status_index');
                $this->createIndexIfNotExists($table, 'subscriptions', 'ends_at', 'subscriptions_ends_at_index');
            });
        }
    }

    /**
     * Crée un index simple s'il n'existe pas déjà
     */
    private function createIndexIfNotExists(Blueprint $table, string $tableName, string $column, string $indexName): void
    {
        if (!$this->hasIndex($tableName, $indexName)) {
            $table->index($column);
        }
    }

    /**
     * Crée un index composite s'il n'existe pas déjà
     */
    private function createCompositeIndexIfNotExists(Blueprint $table, string $tableName, array $columns, string $indexName): void
    {
        if (!$this->hasIndex($tableName, $indexName)) {
            $table->index($columns, $indexName);
        }
    }

    /**
     * Vérifie si un index existe déjà
     */
    private function hasIndex(string $table, string $indexName): bool
    {
        $connection = DB::connection();
        $driver = $connection->getDriverName();
        
        try {
            if ($driver === 'sqlite') {
                // Pour SQLite
                $result = $connection->selectOne(
                    "SELECT name FROM sqlite_master WHERE type='index' AND name=? AND tbl_name=?",
                    [$indexName, $table]
                );
                return $result !== null;
            } elseif ($driver === 'mysql') {
                // Pour MySQL
                $database = $connection->getDatabaseName();
                $result = $connection->selectOne(
                    "SELECT COUNT(*) as count FROM information_schema.statistics 
                     WHERE table_schema = ? AND table_name = ? AND index_name = ?",
                    [$database, $table, $indexName]
                );
                return $result && $result->count > 0;
            } else {
                // Pour PostgreSQL
                $result = $connection->selectOne(
                    "SELECT COUNT(*) as count FROM pg_indexes 
                     WHERE tablename = ? AND indexname = ?",
                    [$table, $indexName]
                );
                return $result && $result->count > 0;
            }
        } catch (\Exception $e) {
            // En cas d'erreur, on suppose que l'index n'existe pas
            return false;
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['is_verified']);
            $table->dropIndex(['role', 'is_verified']);
        });

        Schema::table('listings', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['type']);
            $table->dropIndex(['city']);
            $table->dropIndex(['is_featured']);
            $table->dropIndex(['user_id', 'status']);
            $table->dropIndex(['created_at']);
            $table->dropIndex('listings_search_idx');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['requested_date']);
            $table->dropIndex(['listing_id', 'status']);
            $table->dropIndex(['client_id', 'status']);
            $table->dropIndex(['created_at']);
        });

        if (Schema::hasTable('messages')) {
            Schema::table('messages', function (Blueprint $table) {
                $table->dropIndex(['sender_id', 'receiver_id']);
                $table->dropIndex(['receiver_id', 'is_read']);
                $table->dropIndex(['created_at']);
            });
        }

        if (Schema::hasTable('subscriptions')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->dropIndex(['user_id', 'status']);
                $table->dropIndex(['status']);
                $table->dropIndex(['ends_at']);
            });
        }
    }
};
