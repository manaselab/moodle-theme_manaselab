@theme @theme_manaselab
Feature: Header of the Manas E-Lab theme
  In order to reach the platform from any page
  As a visitor or as a member
  I need the header to carry the frame of the theme, with a way in for whoever has no account

  # The four items of the platform (Community, Calls, Training, Space bookings)
  # are custom menu items of the site, not code of the theme, so they are not
  # asserted here. What this feature covers is what the theme itself adds.

  # The language menu itself is not asserted here. It only exists on a site with
  # more than one translation, and a Behat run has one; what is asserted is that
  # the copy the core prints in the bar stays empty, which is what the theme does
  # to it. Who gets a menu, and what each row carries, is covered by the unit
  # tests of \theme_manaselab\output\components\language_menu and of
  # core_renderer::navbar_plugin_output(), which can fake a second translation.

  Background:
    Given the following config values are set as admin:
      | theme        | manaselab |
      | registerauth | email     |
      | forcelogin   | 0         |
      | enablemyhome | 1         |
    And the following "users" exist:
      | username | firstname | lastname | email              |
      | member   | Aida      | Nurlan   | member@example.com |

  Scenario: A visitor is offered both signing in and creating an account
    When I am on site homepage
    Then "Create new account" "link" should exist in the ".manaselab-navbar-signup" "css_element"
    And I should see "Log in" in the "#usernavigation" "css_element"
    And ".langmenu" "css_element" should not exist

  @javascript
  Scenario: A visitor gets no menu in the header
    When I am on site homepage
    Then ".primary-navigation" "css_element" should not be visible
    And I change window size to "360x640"
    And ".navbar-toggler" "css_element" should not be visible

  @javascript
  Scenario: A member gets the menu back
    Given I log in as "member"
    When I am on site homepage
    Then ".primary-navigation" "css_element" should be visible

  Scenario: A member keeps the language menu in the bar but is not offered an account any more
    Given I log in as "member"
    When I am on site homepage
    Then ".manaselab-navbar-signup" "css_element" should not exist
    And ".langmenu" "css_element" should not exist

  Scenario: With registration closed the account button disappears
    Given the following config values are set as admin:
      | registerauth |  |
    When I am on site homepage
    Then ".manaselab-navbar-signup" "css_element" should not exist
    And I should see "Log in" in the "#usernavigation" "css_element"

  @javascript
  Scenario: On a narrow screen the brand stays and the menu collapses
    Given I log in as "member"
    And I change window size to "360x640"
    When I am on site homepage
    Then ".navbar-brand" "css_element" should be visible
    And ".navbar-toggler" "css_element" should be visible
