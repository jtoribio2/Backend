
<?php

/**
 * Componente: acciones de administración de usuarios.
 *
 * Variables recibidas:
 * @var array $usuari
 * @var string $csrfToken
 * @var int $paginaActual
 * @var bool $esUsuariActual
 */

$idUsuari = (int) $usuari['id'];

?>

<div class="flex flex-wrap items-center gap-2">

    <!-- EDITAR USUARIO -->
    <button
        type="button"
        onclick="document.getElementById('editar-usuario-<?= $idUsuari ?>').showModal()"
        class="rounded-md border border-[#203B3B] px-3 py-2 text-xs font-semibold text-[#203B3B] transition-colors hover:bg-[#203B3B] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#805400]"
        aria-label="Editar usuario <?= escapar((string) $usuari['nombre']) ?>">

        Editar

    </button>

    <!-- CAMBIAR ROL Y ELIMINAR -->
    <?php if (!$esUsuariActual): ?>

        <!-- BOTÓN CAMBIAR ROL -->
        <button
            type="button"
            onclick="document.getElementById('confirmar-rol-<?= $idUsuari ?>').showModal()"
            class="rounded-md border border-[#D8B56A] px-3 py-2 text-xs font-semibold text-[#805400] transition-colors hover:bg-[#FFF8E8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#805400]">

            <?= $usuari['rol'] === 'ADMIN' ? 'Hacer usuario' : 'Hacer admin' ?>

        </button>

        <!-- BOTÓN ELIMINAR -->
        <button
            type="button"
            onclick="document.getElementById('confirmar-eliminar-<?= $idUsuari ?>').showModal()"
            class="rounded-md border border-red-300 px-3 py-2 text-xs font-semibold text-red-700 transition-colors hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">

            Eliminar

        </button>

    <?php else: ?>

        <span class="rounded-md bg-[#F3F2EE] px-3 py-2 text-xs font-semibold text-[#595959]">
            Tu cuenta
        </span>

    <?php endif; ?>

</div>


<!-- ====================================== -->
<!-- MODAL DE CONFIRMACIÓN: CAMBIAR ROL -->
<!-- ====================================== -->

<?php if (!$esUsuariActual): ?>

<dialog
    id="confirmar-rol-<?= $idUsuari ?>"
    class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-[#D8D6CF] p-0 shadow-xl backdrop:bg-black/50">

    <div class="p-6">

        <div class="mb-5 flex items-start gap-4">

            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#FFF8E8]">

                <svg
                    class="h-6 w-6 text-[#805400]"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    aria-hidden="true">

                    <path d="M12 15v-3m0-4h.01"></path>
                    <path d="M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13a2 2 0 0 0-3.4-.1Z"></path>

                </svg>

            </div>

            <div>

                <p class="text-xs font-bold uppercase tracking-widest text-[#805400]">
                    HABITATE · ADMINISTRACIÓN
                </p>

                <h2 class="mt-1 text-xl font-bold text-[#203B3B]">
                    ¿Confirmar cambio de rol?
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-[#595959]">
                    ¿Estás seguro de que quieres cambiar el rol de
                    <strong><?= escapar((string) $usuari['nombre']) ?></strong>?
                </p>

            </div>

        </div>

        <div class="flex justify-end gap-3 border-t border-[#E8E6DF] pt-5">

            <button
                type="button"
                onclick="document.getElementById('confirmar-rol-<?= $idUsuari ?>').close()"
                class="rounded-md border border-[#D8D6CF] px-5 py-3 text-sm font-semibold text-[#595959] transition-colors hover:bg-[#F3F2EE]">

                Cancelar

            </button>

            <form
                method="POST"
                action="<?= BASE_PATH ?>admin/usuarios.php">

                <input type="hidden" name="csrf_token" value="<?= escapar($csrfToken) ?>">
                <input type="hidden" name="accion" value="cambiar_rol">
                <input type="hidden" name="id" value="<?= $idUsuari ?>">
                <input type="hidden" name="pagina" value="<?= (int) $paginaActual ?>">

                <input
                    type="hidden"
                    name="rol"
                    value="<?= $usuari['rol'] === 'ADMIN' ? 'USER' : 'ADMIN' ?>">

                <button
                    type="submit"
                    class="rounded-md bg-[#203B3B] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#315858]">

                    Confirmar

                </button>

            </form>

        </div>

    </div>

</dialog>


<!-- ====================================== -->
<!-- MODAL DE CONFIRMACIÓN: ELIMINAR -->
<!-- ====================================== -->

<dialog
    id="confirmar-eliminar-<?= $idUsuari ?>"
    class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-[#D8D6CF] p-0 shadow-xl backdrop:bg-black/50">

    <div class="p-6">

        <div class="mb-5 flex items-start gap-4">

            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-50">

                <svg
                    class="h-6 w-6 text-red-600"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    aria-hidden="true">

                    <path d="M3 6h18"></path>
                    <path d="M8 6V4h8v2"></path>
                    <path d="m19 6-1 14H6L5 6"></path>
                    <path d="M10 11v5m4-5v5"></path>

                </svg>

            </div>

            <div>

                <p class="text-xs font-bold uppercase tracking-widest text-red-600">
                    HABITATE · ADMINISTRACIÓN
                </p>

                <h2 class="mt-1 text-xl font-bold text-[#203B3B]">
                    ¿Eliminar usuario?
                </h2>

                <p class="mt-2 text-sm leading-relaxed text-[#595959]">
                    ¿Estás seguro de que quieres eliminar a
                    <strong><?= escapar((string) $usuari['nombre']) ?></strong>?
                </p>

                <p class="mt-2 text-sm font-semibold text-red-600">
                    Esta acción no se puede deshacer.
                </p>

            </div>

        </div>

        <div class="flex justify-end gap-3 border-t border-[#E8E6DF] pt-5">

            <button
                type="button"
                onclick="document.getElementById('confirmar-eliminar-<?= $idUsuari ?>').close()"
                class="rounded-md border border-[#D8D6CF] px-5 py-3 text-sm font-semibold text-[#595959] transition-colors hover:bg-[#F3F2EE]">

                Cancelar

            </button>

            <form
                method="POST"
                action="<?= BASE_PATH ?>admin/usuarios.php">

                <input type="hidden" name="csrf_token" value="<?= escapar($csrfToken) ?>">
                <input type="hidden" name="accion" value="eliminar">
                <input type="hidden" name="id" value="<?= $idUsuari ?>">
                <input type="hidden" name="pagina" value="<?= (int) $paginaActual ?>">

                <button
                    type="submit"
                    class="rounded-md bg-red-600 px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-red-700">

                    Sí, eliminar

                </button>

            </form>

        </div>

    </div>

</dialog>

<?php endif; ?>


<!-- ====================================== -->
<!-- MODAL DE EDICIÓN -->
<!-- ====================================== -->

<dialog
    id="editar-usuario-<?= $idUsuari ?>"
    class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-xl border border-[#D8D6CF] p-0 shadow-xl backdrop:bg-black/50">

    <div class="p-6">

        <!-- CABECERA -->
        <div class="mb-6 flex items-center justify-between gap-4">

            <div>

                <p class="text-xs font-bold uppercase tracking-widest text-[#805400]">
                    HABITATE · ADMINISTRACIÓN
                </p>

                <h2 class="mt-2 text-xl font-bold text-[#203B3B]">
                    Editar usuario
                </h2>

                <p class="mt-1 text-sm text-[#595959]">
                    Modifica los datos de la cuenta.
                </p>

            </div>

            <button
                type="button"
                onclick="document.getElementById('editar-usuario-<?= $idUsuari ?>').close()"
                class="rounded-md px-3 py-2 text-xl text-[#595959] hover:bg-[#F3F2EE]"
                aria-label="Cerrar ventana">

                &times;

            </button>

        </div>

        <!-- FORMULARIO -->
        <form
            method="POST"
            action="<?= BASE_PATH ?>admin/usuarios.php"
            class="space-y-4">

            <input type="hidden" name="csrf_token" value="<?= escapar($csrfToken) ?>">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" value="<?= $idUsuari ?>">
            <input type="hidden" name="pagina" value="<?= (int) $paginaActual ?>">

            <!-- NOMBRE -->
            <div>

                <label
                    for="nombre-<?= $idUsuari ?>"
                    class="mb-2 block text-sm font-semibold text-[#203B3B]">

                    Nombre

                </label>

                <input
                    type="text"
                    id="nombre-<?= $idUsuari ?>"
                    name="nombre"
                    value="<?= escapar((string) $usuari['nombre']) ?>"
                    maxlength="150"
                    required
                    class="w-full rounded-md border border-[#D8D6CF] px-4 py-3 text-sm outline-none transition-colors focus:border-[#203B3B] focus:ring-2 focus:ring-[#203B3B]/10">

            </div>

            <!-- DNI -->
            <div>

                <label
                    for="dni-<?= $idUsuari ?>"
                    class="mb-2 block text-sm font-semibold text-[#203B3B]">

                    DNI

                </label>

                <input
                    type="text"
                    id="dni-<?= $idUsuari ?>"
                    name="dni"
                    value="<?= escapar((string) ($usuari['dni'] ?? '')) ?>"
                    maxlength="9"
                    required
                    class="w-full rounded-md border border-[#D8D6CF] px-4 py-3 text-sm uppercase outline-none transition-colors focus:border-[#203B3B] focus:ring-2 focus:ring-[#203B3B]/10">

            </div>

            <!-- EMAIL -->
            <div>

                <label
                    for="email-<?= $idUsuari ?>"
                    class="mb-2 block text-sm font-semibold text-[#203B3B]">

                    Email

                </label>

                <input
                    type="email"
                    id="email-<?= $idUsuari ?>"
                    name="email"
                    value="<?= escapar((string) $usuari['email']) ?>"
                    maxlength="255"
                    required
                    class="w-full rounded-md border border-[#D8D6CF] px-4 py-3 text-sm outline-none transition-colors focus:border-[#203B3B] focus:ring-2 focus:ring-[#203B3B]/10">

            </div>

            <!-- BOTONES -->
            <div class="flex flex-wrap justify-end gap-3 border-t border-[#E8E6DF] pt-5">

                <button
                    type="button"
                    onclick="document.getElementById('editar-usuario-<?= $idUsuari ?>').close()"
                    class="rounded-md border border-[#D8D6CF] px-5 py-3 text-sm font-semibold text-[#595959] transition-colors hover:bg-[#F3F2EE]">

                    Cancelar

                </button>

                <button
                    type="submit"
                    class="rounded-md bg-[#203B3B] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#315858]">

                    Guardar cambios

                </button>

            </div>

        </form>

    </div>

</dialog>
