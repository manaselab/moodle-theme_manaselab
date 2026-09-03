@theme @theme_manaselab
Feature: Institutional footer of the Manas E-Lab theme
  In order to meet the visibility rules of the funding body
  As a visitor or as a member
  I need the grant number and the disclaimer on every navigation page

  Background:
    Given the following config values are set as admin:
      | theme        | manaselab |
      | forcelogin   | 0         |
      | enablemyhome | 1         |
    And the following "users" exist:
      | username | firstname | lastname | email              |
      | member   | Aida      | Nurlan   | member@example.com |
    And the following "courses" exist:
      | fullname     | shortname |
      | Prototyping  | proto     |

  Scenario: The front page gets the full footer
    When I am on site homepage
    Then I should see "101236593" in the ".manaselab-footer" "css_element"
    And I should see "EACEA" in the ".manaselab-footer" "css_element"
    And ".manaselab-footer--full" "css_element" should exist
    And I should see "Powered by Moodle" in the ".manaselab-footer__legal" "css_element"

  Scenario: Every other page gets the compact footer, disclaimer included
    Given I log in as "member"
    When I am on the "Prototyping" "Course" page
    Then ".manaselab-footer--compact" "css_element" should exist
    And I should see "101236593" in the ".manaselab-footer" "css_element"
    And I should see "EACEA" in the ".manaselab-footer" "css_element"
    And I should see "elab@manas.edu.kg" in the ".manaselab-footer" "css_element"
    And ".manaselab-footer__legal" "css_element" should not exist

  Scenario: The configured links reach the front page footer
    Given the following config values are set as admin:
      | social_facebook_url | https://example.org/facebook | theme_manaselab |
      | privacy_url         | /admin/tool/policy/index.php  | theme_manaselab |
      | nav_calls_url       | /course/index.php            | theme_manaselab |
    When I am on site homepage
    Then I should see "Facebook" in the ".manaselab-footer__links" "css_element"
    And I should see "Calls" in the ".manaselab-footer__links" "css_element"
    And I should see "Log in" in the ".manaselab-footer__links" "css_element"
    And I should see "Privacy" in the ".manaselab-footer__legal" "css_element"

  Scenario: A member is not offered the sign-in link in the footer
    Given the following config values are set as admin:
      | nav_calls_url | /course/index.php | theme_manaselab |
    And I log in as "member"
    When I am on site homepage
    Then I should see "Calls" in the ".manaselab-footer__links" "css_element"
    And I should not see "Log in" in the ".manaselab-footer__links" "css_element"

  Scenario: The administrator gets the footer on an administration page
    Given I log in as "admin"
    When I navigate to "Appearance > Themes" in site administration
    Then I should see "101236593" in the ".manaselab-footer" "css_element"

  Scenario: Clearing the contact address drops the contact line, not the footer
    Given the following config values are set as admin:
      | contact_email |  | theme_manaselab |
    And I log in as "member"
    When I am on the "Prototyping" "Course" page
    Then I should see "101236593" in the ".manaselab-footer" "css_element"
    And ".manaselab-footer__contact" "css_element" should not exist

  Scenario: Without an emblem uploaded the footer still carries the text
    When I am on site homepage
    Then ".manaselab-footer__emblem" "css_element" should not exist
    And I should see "101236593" in the ".manaselab-footer" "css_element"
