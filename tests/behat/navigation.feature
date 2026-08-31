@theme @theme_manaselab
Feature: Header of the Manas E-Lab theme
  In order to reach the areas of the platform
  As a visitor or as a member
  I need the header to carry the validated items, and only the ones that are configured

  Background:
    Given the following config values are set as admin:
      | theme             | manaselab            |                 |
      | registerauth      | email                |                 |
      | nav_community_url | /mod/forum/index.php | theme_manaselab |
      | nav_calls_url     | /course/index.php    | theme_manaselab |
      | nav_training_url  | /course/             | theme_manaselab |
      | nav_booking_url   | /mod/booking/        | theme_manaselab |
    And the following "users" exist:
      | username | firstname | lastname | email             |
      | member   | Aida      | Nurlan   | member@example.com |

  Scenario: A visitor sees the four items of the platform and no dashboard
    When I am on site homepage
    Then I should see "Community" in the ".primary-navigation" "css_element"
    And I should see "Calls" in the ".primary-navigation" "css_element"
    And I should see "Training" in the ".primary-navigation" "css_element"
    And I should see "Space bookings" in the ".primary-navigation" "css_element"
    And I should not see "Dashboard" in the ".primary-navigation" "css_element"

  Scenario: A visitor is offered both signing in and creating an account
    When I am on site homepage
    Then "Create new account" "link" should exist in the ".manaselab-navbar-signup" "css_element"
    And I should see "Log in" in the "#usernavigation" "css_element"
    And ".langmenu" "css_element" should exist in the "#usernavigation" "css_element"

  Scenario: A member gets the dashboard in second position
    Given I log in as "member"
    When I am on site homepage
    Then I should see "Dashboard" in the ".primary-navigation" "css_element"
    And ".manaselab-navbar-signup" "css_element" should not exist

  Scenario: An item without a URL configured is not shown
    Given the following config values are set as admin:
      | nav_training_url |  | theme_manaselab |
    When I am on site homepage
    Then I should see "Community" in the ".primary-navigation" "css_element"
    And I should not see "Training" in the ".primary-navigation" "css_element"

  @javascript
  Scenario: On a narrow screen the items move into the three bar menu
    Given I change window size to "360x640"
    When I am on site homepage
    Then ".navbar-brand" "css_element" should be visible
    And ".navbar-toggler" "css_element" should be visible
    And I click on ".navbar-toggler" "css_element"
    And I should see "Community" in the ".drawer-primary" "css_element"
    And I should see "Space bookings" in the ".drawer-primary" "css_element"
