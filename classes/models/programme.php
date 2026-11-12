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

namespace theme_manaselab\models;

use core\context;
use core\url;
use core_component;
use core_text;

/**
 * One programme of the Programs plugin (enrol_programs), as the dashboard shows it.
 *
 * The theme only reads the tables of the plugin, so the dashboard keeps working when
 * the plugin is missing: every finder then returns nothing. A programme the user is
 * allocated to opens its page under My programs; one the user is not allocated to
 * opens its page in the catalogue, where the user requests access.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class programme {
    /** @var int Characters of the description the card keeps; the card cuts it further with CSS. */
    private const SUMMARY_LENGTH = 300;

    /**
     * Constructor.
     *
     * @param \stdClass $record    Row of the programmes table.
     * @param bool      $allocated Whether the user is allocated to the programme.
     * @param bool      $completed Whether the user has completed it.
     */
    private function __construct(
        /** @var \stdClass Row of the programmes table. */
        private readonly \stdClass $record,
        /** @var bool Whether the user is allocated to the programme. */
        public readonly bool $allocated,
        /** @var bool Whether the user has completed it. */
        public readonly bool $completed,
    ) {
    }

    /**
     * Whether the Programs plugin is installed.
     *
     * @return bool True when its tables can be read.
     */
    public static function is_available(): bool {
        return core_component::get_component_directory('enrol_programs') !== null
            && get_config('enrol_programs', 'version') !== false;
    }

    /**
     * The programmes the user is allocated to, newest allocation first.
     *
     * @param  int   $userid Identifier of the user.
     * @param  int   $limit  Most programmes to return.
     * @return self[]        The programmes, in reading order.
     */
    public static function find_of_user(int $userid, int $limit): array {
        global $DB;

        if ($limit < 1 || !self::is_available()) {
            return [];
        }

        $sql = "SELECT p.*, a.timecompleted AS allocationcompleted
                  FROM {enrol_programs_allocations} a
                  JOIN {enrol_programs_programs} p ON p.id = a.programid
                 WHERE a.userid = :userid AND a.archived = 0 AND p.archived = 0
              ORDER BY a.timeallocated DESC, p.id DESC";
        $records = $DB->get_records_sql($sql, ['userid' => $userid], 0, $limit);

        return array_values(array_map(
            fn(\stdClass $record): self => new self($record, true, !empty($record->allocationcompleted)),
            $records,
        ));
    }

    /**
     * The public programme to invite the user to, when the user has none.
     *
     * @return self|null The oldest public programme still open, or null when there is none.
     */
    public static function find_featured(): ?self {
        global $DB;

        if (!self::is_available()) {
            return null;
        }

        $records = $DB->get_records('enrol_programs_programs', ['public' => 1, 'archived' => 0], 'id ASC', '*', 0, 1);
        $record = reset($records);

        return $record ? new self($record, false, false) : null;
    }

    /**
     * Identifier of the programme.
     *
     * @return int The identifier.
     */
    public function get_id(): int {
        return (int) $this->record->id;
    }

    /**
     * The name of the programme, ready to print.
     *
     * @return string The name, filtered in the context of the programme.
     */
    public function get_name(): string {
        return format_string($this->record->fullname, true, ['context' => $this->get_context()]);
    }

    /**
     * What the programme is about, as plain text.
     *
     * @return string The description without markup, cut at a word.
     */
    public function get_summary(): string {
        $text = format_text($this->record->description, $this->record->descriptionformat, [
            'context' => $this->get_context(),
            'noclean' => false,
        ]);
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8')));

        return core_text::strlen($text) > self::SUMMARY_LENGTH
            ? rtrim(core_text::substr($text, 0, self::SUMMARY_LENGTH)) . '…'
            : $text;
    }

    /**
     * Where the card of the programme leads.
     *
     * @return url The programme under My programs, or in the catalogue when the user is not allocated.
     */
    public function get_url(): url {
        return $this->allocated
            ? new url('/enrol/programs/my/program.php', ['id' => $this->get_id()])
            : new url('/enrol/programs/catalogue/program.php', ['id' => $this->get_id()]);
    }

    /**
     * The image of the programme.
     *
     * @return url|null The image the programme has, or null when it has none.
     */
    public function get_image_url(): ?url {
        $presentation = json_decode((string) ($this->record->presentationjson ?? ''), true);
        if (empty($presentation['image'])) {
            return null;
        }

        return url::make_pluginfile_url(
            $this->get_context()->id,
            'enrol_programs',
            'image',
            $this->get_id(),
            '/',
            $presentation['image'],
        );
    }

    /**
     * The context the programme lives in.
     *
     * @return context The system or the category of the programme.
     */
    private function get_context(): context {
        return context::instance_by_id((int) $this->record->contextid);
    }
}
