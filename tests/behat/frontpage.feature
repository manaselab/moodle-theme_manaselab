@theme @theme_manaselab
Feature: Public front page of the Manas E-Lab theme
  In order to see what the hub is working on without an account
  As a visitor
  I need the three bands built from courses, with their validated empty states

  Background:
    Given the following config values are set as admin:
      | theme        | manaselab |
      | forcelogin   | 0         |
      | enablemyhome | 1         |
    And the following "custom field categories" exist:
      | name        | component   | area   | itemid |
      | Manas E-Lab | core_course | course | 0      |
    And the following "custom fields" exist:
      | name           | category    | type   | shortname     | configdata                                                                                              |
      | Space type     | Manas E-Lab | select | spacetype     | {"options":"call\ntraining\nproject\nmentoring\ncommunity\nevent"}                                      |
      | Call status    | Manas E-Lab | select | callstatus    | {"options":"draft\nsoon\nopen\nclosed\nresolved\narchived"}                                             |
      | Call opens     | Manas E-Lab | date   | callopens     |                                                                                                         |
      | Call closes    | Manas E-Lab | date   | callcloses    |                                                                                                         |
      | Space langs    | Manas E-Lab | text   | spacelangs    |                                                                                                         |
      | Project stage  | Manas E-Lab | select | projectstage  | {"options":"stage1_idea\nstage2_validation\nstage3_mvp\nstage4_traction\nstage5_consolidation"}         |
      | Project sector | Manas E-Lab | select | projectsector | {"options":"agrifood\nhealth\neducation\ntourism\nenergy\nindustry\nict\nretail\nlogistics\nfintech\nsocialimpact\ncreative\nother"} |
      | Project need   | Manas E-Lab | text   | projectneed   |                                                                                                         |

  Scenario: A site with no data shows the three validated empty states
    When I am on site homepage
    Then I should see "No open calls yet" in the "#manaselab-calls" "css_element"
    And I should see "We will publish the next ones here." in the "#manaselab-calls" "css_element"
    And I should see "No training spaces yet" in the "#manaselab-spaces" "css_element"
    And I should see "No projects to show yet" in the "#manaselab-projects" "css_element"

  Scenario: An open call is published to a visitor, with its state and its action
    Given the following "courses" exist:
      | fullname            | shortname | customfield_spacetype | customfield_callstatus |
      | Join the programme  | call1     | 1                     | 3                      |
    When I am on site homepage
    Then I should see "Join the programme" in the "#manaselab-calls" "css_element"
    And I should see "Open" in the "#manaselab-calls" "css_element"
    And "Read the call" "link" should exist in the "#manaselab-calls" "css_element"
    And I should not see "No open calls yet" in the "#manaselab-calls" "css_element"

  Scenario: A call in a state the setting does not name stays off the front page
    Given the following "courses" exist:
      | fullname    | shortname | customfield_spacetype | customfield_callstatus |
      | Draft call  | call1     | 1                     | 1                      |
    When I am on site homepage
    Then I should see "No open calls yet" in the "#manaselab-calls" "css_element"
    And I should not see "Draft call" in the "#manaselab-calls" "css_element"

  Scenario: A hidden call is not published, even though it is open
    Given the following "courses" exist:
      | fullname     | shortname | visible | customfield_spacetype | customfield_callstatus |
      | Hidden call  | call1     | 0       | 1                     | 3                      |
    When I am on site homepage
    Then I should see "No open calls yet" in the "#manaselab-calls" "css_element"
    And I should not see "Hidden call" in the "#manaselab-calls" "css_element"

  Scenario: A learning space is published with its card and its action
    Given the following "courses" exist:
      | fullname                | shortname | summary                  | customfield_spacetype | customfield_spacelangs |
      | From idea to prototype  | train1    | Frame a problem and test | 2                     | en,ru                  |
    When I am on site homepage
    Then I should see "From idea to prototype" in the "#manaselab-spaces" "css_element"
    And I should see "English" in the "#manaselab-spaces" "css_element"
    And I should see "Русский" in the "#manaselab-spaces" "css_element"
    And "Open space" "link" should exist in the "#manaselab-spaces" "css_element"

  Scenario: A project reaches the showcase with its sector and no link
    Given the following "courses" exist:
      | fullname   | shortname | customfield_spacetype | customfield_projectstage | customfield_projectsector | customfield_projectneed |
      | Cold chain | proj1     | 3                     | 3                        | 1                         | Looking for a partner   |
    When I am on site homepage
    Then I should see "Cold chain" in the "#manaselab-projects" "css_element"
    And I should see "Looking for a partner" in the "#manaselab-projects" "css_element"
    And I should not see "No projects to show yet" in the "#manaselab-projects" "css_element"

  Scenario: The band stops at the configured number of cards
    Given the following config values are set as admin:
      | frontpage_space_limit | 1 | theme_manaselab |
    And the following "courses" exist:
      | fullname | shortname | customfield_spacetype |
      | Alpha    | train1    | 2                     |
      | Beta     | train2    | 2                     |
    When I am on site homepage
    Then I should see "Alpha" in the "#manaselab-spaces" "css_element"
    And I should not see "Beta" in the "#manaselab-spaces" "css_element"

  Scenario: The link to the rest of the calls only appears when there is a rest and an address
    Given the following config values are set as admin:
      | frontpage_call_limit | 1                 | theme_manaselab |
      | nav_calls_url        | /course/index.php | theme_manaselab |
    And the following "courses" exist:
      | fullname | shortname | customfield_spacetype | customfield_callstatus |
      | Alpha    | call1     | 1                     | 3                      |
      | Beta     | call2     | 1                     | 3                      |
    When I am on site homepage
    Then "See all calls" "link" should exist in the "#manaselab-calls" "css_element"

  Scenario: With nothing left over the band offers no link to the rest
    Given the following config values are set as admin:
      | nav_calls_url | /course/index.php | theme_manaselab |
    And the following "courses" exist:
      | fullname | shortname | customfield_spacetype | customfield_callstatus |
      | Alpha    | call1     | 1                     | 3                      |
    When I am on site homepage
    Then "See all calls" "link" should not exist in the "#manaselab-calls" "css_element"

  Scenario: A name with an ampersand is printed once, not as an entity
    Given the following "courses" exist:
      | fullname   | shortname | customfield_spacetype | customfield_callstatus |
      | R&D Manas  | call1     | 1                     | 3                      |
    When I am on site homepage
    Then I should see "R&D Manas" in the "#manaselab-calls" "css_element"
    And I should not see "R&amp;D Manas" in the "#manaselab-calls" "css_element"

  Scenario: The bands of the front page sit inside the main landmark
    When I am on site homepage
    Then "main .manaselab-frontpage__bands" "css_element" should exist
    And "main .manaselab-main-content" "css_element" should exist
