<?php

namespace App\Authorization;

use RuntimeException;

/**
 * Control mode for protected authority changes (CAP-02, proposal section "CAP-02 R1 control modes").
 *
 * Only SINGLE_CONTROL is implemented. DUAL_CONTROL needs approval storage, WebAuthn assurance and
 * recovery custodians, none of which exist yet. Until they do, a configured DUAL_CONTROL is refused
 * at boot so the system fails closed instead of silently running single control.
 */
final class ControlMode
{
    public const SINGLE = 'single';

    public const DUAL = 'dual';

    /** The mode configured for this installation (config/authority.php, PSD_CONTROL_MODE). */
    public static function configured(): string
    {
        return (string) config('authority.control_mode', self::SINGLE);
    }

    /**
     * Refuses any mode this build cannot enforce. Unknown values are refused too.
     *
     * @throws RuntimeException when the mode is not implemented
     */
    public static function assertSupported(string $mode): void
    {
        if ($mode === self::SINGLE) {
            return;
        }

        if ($mode === self::DUAL) {
            throw new RuntimeException('Control mode dual is not implemented in this build; set PSD_CONTROL_MODE=single.');
        }

        throw new RuntimeException("Unknown control mode [{$mode}]; set PSD_CONTROL_MODE=single.");
    }
}