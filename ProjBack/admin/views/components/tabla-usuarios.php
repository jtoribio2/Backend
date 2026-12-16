
<?php

/**
 * Componente: tabla de usuarios HABITATE.
 *
 * Variables recibidas:
 * @var array $usuaris
 * @var string $csrfToken
 * @var int $paginaActual
 * @var array $usuariAutenticat
 */

?>

<!-- TABLA DE USUARIOS -->
<section class="overflow-hidden rounded-xl border border-[#D8D6CF] bg-white shadow-sm">

    <!-- CABECERA DE LA TABLA -->
    <div class="border-b border-[#D8D6CF] px-6 py-5">

        <h2 class="text-xl font-bold text-[#203B3B]">
            Usuarios registrados
        </h2>

        <p class="mt-1 text-sm text-[#595959]">
            Listado de cuentas registradas en la plataforma.
        </p>

    </div>

    <?php if (!empty($usuaris)): ?>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[1000px] border-collapse text-left">

                <!-- COLUMNAS -->
                <thead class="bg-[#203B3B] text-white">

                    <tr>

                        <th scope="col" class="px-5 py-4 text-sm font-semibold">
                            ID
                        </th>

                        <th scope="col" class="px-5 py-4 text-sm font-semibold">
                            Nombre
                        </th>

                        <th scope="col" class="px-5 py-4 text-sm font-semibold">
                            DNI
                        </th>

                        <th scope="col" class="px-5 py-4 text-sm font-semibold">
                            Email
                        </th>

                        <th scope="col" class="px-5 py-4 text-sm font-semibold">
                            Rol
                        </th>

                        <th scope="col" class="px-5 py-4 text-sm font-semibold">
                            Cuenta
                        </th>

                        <th scope="col" class="px-5 py-4 text-sm font-semibold">
                            Acciones
                        </th>

                    </tr>

                </thead>

                <!-- FILAS -->
                <tbody class="divide-y divide-[#E8E6DF]">

                    <?php foreach ($usuaris as $usuari): ?>

                        <?php
                        $esUsuariActual = (int) $usuari['id'] ===
                            (int) $usuariAutenticat['id'];
                        ?>

                        <tr class="transition-colors hover:bg-[#F8F7F4]">

                            <!-- ID -->
                            <td class="px-5 py-4 text-sm font-semibold text-[#595959]">
                                <?= (int) $usuari['id'] ?>
                            </td>

                            <!-- NOMBRE -->
                            <td class="px-5 py-4 text-sm font-semibold text-[#203B3B]">
                                <?= escapar((string) $usuari['nombre']) ?>
                            </td>

                            <!-- DNI -->
                            <td class="px-5 py-4 text-sm text-[#595959]">
                                <?= escapar((string) ($usuari['dni'] ?? '')) ?>
                            </td>

                            <!-- EMAIL -->
                            <td class="px-5 py-4 text-sm text-[#595959]">
                                <?= escapar((string) $usuari['email']) ?>
                            </td>

                            <!-- ROL -->
                            <td class="px-5 py-4">

                                <?php if ($usuari['rol'] === 'ADMIN'): ?>

                                    <span class="inline-flex rounded-full border border-[#D8B56A] bg-[#FFF8E8] px-3 py-1 text-xs font-bold text-[#805400]">
                                        ADMIN
                                    </span>

                                <?php else: ?>

                                    <span class="inline-flex rounded-full border border-[#D8D6CF] bg-[#F3F2EE] px-3 py-1 text-xs font-bold text-[#595959]">
                                        USUARIO
                                    </span>

                                <?php endif; ?>

                            </td>

                            <!-- TIPO DE CUENTA -->
                            <td class="px-5 py-4">

                                <?php if (!empty($usuari['github_id'])): ?>

                                    <span class="inline-flex rounded-full bg-[#F1F1F1] px-3 py-1 text-xs font-semibold text-[#333333]">
                                        GitHub
                                    </span>

                                <?php else: ?>

                                    <span class="inline-flex rounded-full bg-[#EDF3F1] px-3 py-1 text-xs font-semibold text-[#203B3B]">
                                        Tradicional
                                    </span>

                                <?php endif; ?>

                            </td>

                            <!-- ACCIONES -->
                            <td class="px-5 py-4">

                                <?php
                                require __DIR__ . '/acciones-usuario.php';
                                ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <!-- SIN USUARIOS -->
        <div class="px-6 py-16 text-center">

            <p class="text-lg font-semibold text-[#203B3B]">
                No hay usuarios registrados.
            </p>

            <p class="mt-2 text-sm text-[#595959]">
                Cuando se registren nuevos usuarios aparecerán aquí.
            </p>

        </div>

    <?php endif; ?>

</section>
