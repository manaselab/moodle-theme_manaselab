@theme @theme_manaselab
Feature: Dashboard of the Manas E-Lab theme
  In order to see what is waiting for me
  As a member of the hub
  I need the dashboard of my own situation, with the sections that situation calls for

  Background:
    Given the following config values are set as admin:
      | theme | manaselab |
    And the following "custom field categories" exist:
      | name        | component   | area   | itemid |
      | Manas E-Lab | core_course | course | 0      |
    And the following "custom fields" exist:
      | name       | category    | type   | shortname | configdata                                                         |
      | Space type | Manas E-Lab | select | spacetype | {"options":"call\ntraining\nproject\nmentoring\ncommunity\nevent"} |
    And the following "users" exist:
      | username | firstname | lastname | email               |
      | newcomer | Aida      | Nurlan   | newcomer@example.com |
      | learner  | Bermet    | Osmon    | learner@example.com  |
      | founder  | Chyngyz   | Sadyk    | founder@example.com  |
      | mentor   | Damira    | Toktogul | mentor@example.com   |
      | boss     | Elmira    | Ulan     | boss@example.com     |
    And the following "courses" exist:
      | fullname               | shortname | customfield_spacetype |
      | From idea to prototype | train1    | 2                     |
      | Cold chain             | proj1     | 3                     |
    And the following "course enrolments" exist:
      | user    | course | role           |
      | learner | train1 | student        |
      | founder | proj1  | student        |
      | mentor  | proj1  | editingteacher |
    And the following "role assigns" exist:
      | user | role    | contextlevel | reference |
      | boss | manager | System       |           |

  Scenario: An account with nothing yet is greeted and offered its spaces section
    Given I log in as "newcomer"
    When I visit "/my/index.php"
    Then I should see "Welcome back, Aida"
    And I should see "Your account is ready. Three things you can do right now."
    And I should see "My spaces" in the "#manaselab-dashboard-spaces" "css_element"
    And "#manaselab-dashboard-start" "css_element" should not exist

  Scenario: With the areas of the platform configured the three routes appear
    Given the following config values are set as admin:
      | nav_calls_url     | /course/index.php | theme_manaselab |
      | nav_training_url  | /course/          | theme_manaselab |
      | nav_community_url | /mod/forum/       | theme_manaselab |
    And I log in as "newcomer"
    When I visit "/my/index.php"
    Then I should see "Start here" in the "#manaselab-dashboard-start" "css_element"

  Scenario: An account with learning spaces only gets the training dashboard
    Given I log in as "learner"
    When I visit "/my/index.php"
    Then I should see "Welcome back, Bermet"
    And I should see "Your learning spaces and what comes next."
    And I should see "From idea to prototype" in the "#manaselab-dashboard-spaces" "css_element"
    And "#manaselab-dashboard-projects" "css_element" should not exist

  Scenario: An account with a project of its own gets the project dashboard
    Given I log in as "founder"
    When I visit "/my/index.php"
    Then I should see "What is waiting for you today, and what comes next."
    And I should see "Cold chain" in the "#manaselab-dashboard-projects" "css_element"

  Scenario: An account that teaches a project gets the mentor dashboard
    Given I log in as "mentor"
    When I visit "/my/index.php"
    Then I should see "The projects you accompany and what needs your review."
    And I should see "Cold chain" in the "#manaselab-dashboard-mentored" "css_element"
    And "#manaselab-dashboard-reviews" "css_element" should exist

  Scenario: A manager of the site gets the manager dashboard
    Given I log in as "boss"
    When I visit "/my/index.php"
    Then I should see "What is waiting for a decision from you."

  Scenario: A manager of one course keeps the dashboard of their own situation
    Given the following "role assigns" exist:
      | user    | role    | contextlevel | reference |
      | learner | manager | Course       | train1    |
    And I log in as "learner"
    When I visit "/my/index.php"
    Then I should see "Your learning spaces and what comes next."
    And I should not see "What is waiting for a decision from you."

  Scenario: The sections of the dashboard sit inside the main landmark
    Given I log in as "learner"
    When I visit "/my/index.php"
    Then "main .manaselab-dashboard__col" "css_element" should exist
    And "main .manaselab-main-content" "css_element" should exist

  Scenario: The drawer of the dashboard carries the pieces the theme paints
    Given I log in as "founder"
    When I visit "/my/index.php"
    Then I should see "Open calls" in the "#theme_boost-drawers-blocks" "css_element"
    And I should see "My mentors" in the "#theme_boost-drawers-blocks" "css_element"

  Scenario: A space with an ampersand in its name is printed once, not as an entity
    Given the following "courses" exist:
      | fullname  | shortname | customfield_spacetype |
      | R&D Manas | train2    | 2                     |
    And the following "course enrolments" exist:
      | user    | course | role    |
      | learner | train2 | student |
    And I log in as "learner"
    When I visit "/my/index.php"
    Then I should see "R&D Manas" in the "#manaselab-dashboard-spaces" "css_element"
    And I should not see "R&amp;D Manas"

  @javascript
  Scenario: Messages share the layout of the dashboard but not the dashboard
    Given I log in as "founder"
    When I visit "/message/index.php"
    Then "#manaselab-dashboard-heading" "css_element" should not exist
    And I should not see "Welcome back, Chyngyz"
    And "[data-region='message-drawer']" "css_element" should exist
    And "#region-main [role='main']" "css_element" should exist
