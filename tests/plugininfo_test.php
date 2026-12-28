<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Unit tests for tiny_aisim plugininfo and privacy provider.
 *
 * @package    tiny_aisim
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tiny_aisim;

use core_privacy\local\metadata\null_provider;
use tiny_aisim\privacy\provider;

/**
 * Unit tests for tiny_aisim.
 *
 * @package    tiny_aisim
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \tiny_aisim\plugininfo
 * @covers     \tiny_aisim\privacy\provider
 */
final class plugininfo_test extends \advanced_testcase {
    /**
     * Buttons, menu items and context configuration are exposed properly.
     */
    public function test_plugininfo_buttons_and_menuitems(): void {
        $context = \context_system::instance();
        $this->assertTrue(plugininfo::is_enabled($context, [], []));
        $this->assertContains('tiny_aisim/aisim', plugininfo::get_available_buttons());
        $this->assertContains('tiny_aisim/aisim', plugininfo::get_available_menuitems());
        $this->assertSame([], plugininfo::get_plugin_configuration_for_context($context, [], []));
    }

    /**
     * Privacy provider implements null_provider and returns its metadata language string key.
     */
    public function test_privacy_provider(): void {
        $this->assertTrue(is_subclass_of(provider::class, null_provider::class));
        $reason = provider::get_reason();
        $this->assertSame('privacy:metadata', $reason);
        $this->assertNotEmpty(get_string($reason, 'tiny_aisim'));
    }

    /**
     * Dynamic imports use the full module name: RequireJS cannot load a relative one (the dialog did not open in 1.0.3).
     */
    public function test_no_relative_dynamic_imports(): void {
        $files = glob(__DIR__ . '/../amd/src/*.js');
        $this->assertNotEmpty($files);
        foreach ($files as $file) {
            $this->assertDoesNotMatchRegularExpression('/\bimport\(\s*[\'"\x60]\./', file_get_contents($file), basename($file));
        }
    }
}
