<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('livraisons', function (Blueprint $table) {
            $table->id();

            // Client
            $table->unsignedBigInteger('client_id');
            $table->foreign('client_id')->references('id')->on('users')->onDelete('cascade');

            // Livreur (assigné par l'admin)
            $table->unsignedBigInteger('livreur_id')->nullable();
            $table->foreign('livreur_id')->references('id')->on('livreurs')->onDelete('set null');

            // Point de départ
            $table->decimal('depart_lat', 10, 8);
            $table->decimal('depart_lng', 11, 8);
            $table->string('depart_ville')->nullable();
            $table->string('depart_quartier')->nullable();
            $table->string('depart_adresse')->nullable();
            $table->string('depart_contact')->nullable()->comment('Numéro à appeler au point de départ');

            // Point d'arrivée
            $table->decimal('arrivee_lat', 10, 8);
            $table->decimal('arrivee_lng', 11, 8);
            $table->string('arrivee_ville')->nullable();
            $table->string('arrivee_quartier')->nullable();
            $table->string('arrivee_adresse')->nullable();
            $table->string('arrivee_contact')->nullable()->comment('Numéro à appeler à la livraison');

            // Véhicule et tarification
            $table->enum('vehicle_type', ['moto', 'tricycle', 'fourgonnette']);
            $table->decimal('distance_km', 10, 2)->nullable()->comment('Distance calculée en km');
            $table->decimal('prix_par_km_applique', 10, 2)->nullable()->comment('Tarif au km appliqué au moment de la demande');
            $table->decimal('prix_fixe_applique', 10, 2)->nullable()->comment('Frais fixes appliqués');
            $table->decimal('montant_total', 10, 2)->nullable()->comment('Montant total calculé en XOF');

            // Statut de la livraison
            $table->enum('status', [
                'pending',      // En attente d'assignation
                'assigned',     // Assigné à un livreur
                'accepted',     // Accepté par le livreur
                'picked_up',    // Colis récupéré (en route)
                'delivered',    // Livré
                'cancelled',    // Annulé
            ])->default('pending');

            // Notes et informations complémentaires
            $table->text('notes')->nullable();
            $table->string('reference')->unique()->comment('Référence unique de la livraison');

            // Horodatages importants
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancel_reason')->nullable();

            $table->timestamps();

            $table->index(['client_id', 'status']);
            $table->index(['livreur_id', 'status']);
            $table->index('status');
            $table->index('created_at');
    $table->engine = 'MyISAM';
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livraisons');
    }
};
