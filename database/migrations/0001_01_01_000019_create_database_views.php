<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Today's Appointments View
        DB::statement("
            CREATE OR REPLACE VIEW v_todays_appointments AS
            SELECT
                a.id,
                a.appointment_number,
                a.queue_number,
                a.estimated_start_time,
                a.status,
                a.reason_for_visit,
                a.vet_id,
                u_vet.name AS vet_name,
                a.customer_id,
                u_cust.name AS customer_name,
                u_cust.phone AS customer_phone,
                a.pet_id,
                p.name AS pet_name,
                p.species AS pet_species,
                st.name AS service_name,
                st.duration_minutes
            FROM appointments a
            JOIN users u_vet ON a.vet_id = u_vet.id
            JOIN users u_cust ON a.customer_id = u_cust.id
            JOIN pets p ON a.pet_id = p.id
            JOIN service_types st ON a.service_type_id = st.id
            WHERE a.appointment_date = CURDATE()
            ORDER BY a.vet_id, a.queue_number
        ");

        // Vets Listing View
        DB::statement("
            CREATE OR REPLACE VIEW v_vets_listing AS
            SELECT
                u.id,
                u.name,
                u.email,
                u.phone,
                u.is_active,
                vp.slvc_registration_number,
                vp.specialization,
                vp.qualifications,
                vp.years_of_experience,
                vp.profile_photo,
                COALESCE(AVG(vr.rating), 0) AS avg_rating,
                COUNT(DISTINCT vr.id) AS review_count
            FROM users u
            JOIN veterinarian_profiles vp ON u.id = vp.user_id
            LEFT JOIN vet_reviews vr ON u.id = vr.vet_id
            WHERE u.role = 'vet'
            GROUP BY u.id, u.name, u.email, u.phone, u.is_active,
                     vp.slvc_registration_number, vp.specialization,
                     vp.qualifications, vp.years_of_experience, vp.profile_photo
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_vets_listing');
        DB::statement('DROP VIEW IF EXISTS v_todays_appointments');
    }
};
