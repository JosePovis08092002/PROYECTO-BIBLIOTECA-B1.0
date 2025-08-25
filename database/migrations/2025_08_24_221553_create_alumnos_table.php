public function up(): void
{
    Schema::create('alumnos', function (Blueprint $table) {
        $table->id();
        $table->string('codigo')->unique();
        $table->string('nombre');
        $table->string('apellido');
        $table->string('facultad');
        $table->string('carrera');
        $table->timestamps();
    });
}
