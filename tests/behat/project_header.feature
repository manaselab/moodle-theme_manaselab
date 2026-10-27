@theme @theme_manaselab
Feature: Header of a project space in the Manas E-Lab theme
  In order to know where my project stands without leaving it
  As a member of a project team
  I need a header on top of the project course with its stage, its sector, its people and my next step

  Background:
    Given the following config values are set as admin:
      | theme | manaselab |
    And the following "custom field categories" exist:
      | name        | component   | area   | itemid |
      | Manas E-Lab | core_course | course | 0      |
    And the following "custom fields" exist:
      | name           | category    | type   | shortname     | configdata                                                                                                                                       |
      | Space type     | Manas E-Lab | select | spacetype     | {"options":"call\ntraining\nproject\nmentoring\ncommunity\nevent"}                                                                               |
      | Project stage  | Manas E-Lab | select | projectstage  | {"options":"stage1_idea\nstage2_validation\nstage3_mvp\nstage4_traction\nstage5_consolidation"}                                                  |
      | Project sector | Manas E-Lab | select | projectsector | {"options":"agrifood\nhealth\neducation\ntourism\nenergy\nindustry\nict\nretail\nlogistics\nfintech\nsocialimpact\ncreative\nother\nspacetech"} |
    And the following "users" exist:
      | username | firstname | lastname | email                |
      | founder  | Chyngyz   | Sadyk    | founder@example.com  |
      | partner  | Aibek     | Moldo    | partner@example.com  |
      | mentor   | Damira    | Toktogul | mentor@example.com   |
    And the following "courses" exist:
      | fullname               | shortname | enablecompletion | customfield_spacetype | customfield_projectstage | customfield_projectsector |
      | Cold chain             | proj1     | 1                | 3                     | 2                        | 1                         |
      | Cubesat                | proj2     | 1                | 3                     |                          | 14                        |
      | From idea to prototype | train1    | 1                | 2                     |                          |                           |
    And the following "activities" exist:
      | activity | name                | course | idnumber | completion |
      | page     | Customer interviews | proj1  | page1    | 1          |
    And the following "course enrolments" exist:
      | user    | course | role           |
      | founder | proj1  | student        |
      | partner | proj1  | student        |
      | mentor  | proj1  | editingteacher |
      | founder | proj2  | student        |
      | founder | train1 | student        |

  Scenario: A member of the team reads the header of the project
    Given I log in as "founder"
    When I am on "Cold chain" course homepage
    Then I should see "Cold chain" in the ".manaselab-projhead h1" "css_element"
    And I should see "Stage 2 · Validation" in the ".manaselab-projhead" "css_element"
    And I should see "Agri-food" in the ".manaselab-projhead" "css_element"
    And I should see "Aibek Moldo" in the ".manaselab-projhead__team" "css_element"
    And I should see "Damira Toktogul" in the ".manaselab-projhead__mentors" "css_element"
    And I should see "0% complete" in the ".manaselab-projhead" "css_element"
    And I should see "Go to Customer interviews" in the ".manaselab-projhead" "css_element"

  Scenario: An activity page of the project keeps the header
    Given I log in as "founder"
    When I am on the "Customer interviews" "page activity" page
    Then ".manaselab-projhead" "css_element" should exist

  Scenario: A project with no stage, no mentor and an unknown sector says so without placeholders
    Given I log in as "founder"
    When I am on "Cubesat" course homepage
    Then I should see "Stage not set yet" in the ".manaselab-projhead" "css_element"
    And I should see "No mentor assigned yet" in the ".manaselab-projhead" "css_element"
    And I should not see "[[sector_"

  Scenario: A course of another type has no project header
    Given I log in as "founder"
    When I am on "From idea to prototype" course homepage
    Then ".manaselab-projhead" "css_element" should not exist

  @javascript
  Scenario: The header fits a phone screen
    Given I change viewport size to "375x812"
    And I log in as "founder"
    When I am on "Cold chain" course homepage
    Then I should see "Cold chain" in the ".manaselab-projhead h1" "css_element"
    And I should see "Go to Customer interviews" in the ".manaselab-projhead" "css_element"

  Scenario: Only the lead of the project gets the button to edit it
    Given the following "roles" exist:
      | shortname   | name         | archetype |
      | projectlead | Project lead |           |
    And the following "permission overrides" exist:
      | capability                          | permission | role        | contextlevel | reference |
      | local/manaselabproject:editproject  | Allow      | projectlead | Course       | proj1     |
    And the following "role assigns" exist:
      | user    | role        | contextlevel | reference |
      | founder | projectlead | Course       | proj1     |
    When I log in as "founder"
    And I am on "Cold chain" course homepage
    Then "Edit my project" "link" should exist in the ".manaselab-projhead" "css_element"
    And I log out
    And I log in as "partner"
    And I am on "Cold chain" course homepage
    And "Edit my project" "link" should not exist in the ".manaselab-projhead" "css_element"
