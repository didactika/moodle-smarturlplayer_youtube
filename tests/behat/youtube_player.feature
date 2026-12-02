@mod @mod_smarturl @smarturlplayer_youtube @javascript
Feature: The Player for YouTube
  In order to show YouTube videos as the site wants them
  As a participant
  I see a YouTube link of Smart URL in the YouTube player with the settings of the site

  Background:
    Given the following "courses" exist:
      | fullname     | shortname |
      | Video course | VIDEO     |
    And the following "activities" exist:
      | activity | course | idnumber | name         | externalurl                       | display_mode |
      | smarturl | VIDEO  | lesson   | Video lesson | https://youtu.be/dQw4w9WgXcQ?t=30 | EMBED        |

  Scenario: Without settings the video embeds privately, from where the link starts
    When I am on the "Video lesson" "smarturl activity" page logged in as "admin"
    Then "iframe[src^='https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?start=30']" "css_element" should exist
    And "iframe[src*='rel=0'][src*='iv_load_policy=3']" "css_element" should exist
    And "iframe[allow*='encrypted-media'][allow*='gyroscope'][allow*='picture-in-picture']" "css_element" should exist

  Scenario: The settings of the site reach the player
    Given the following config values are set as admin:
      | config   | value    | plugin                 |
      | domain   | standard | smarturlplayer_youtube |
      | autoplay | 1        | smarturlplayer_youtube |
      | mute     | 1        | smarturlplayer_youtube |
    When I am on the "Video lesson" "smarturl activity" page logged in as "admin"
    Then "iframe[src^='https://www.youtube.com/embed/dQw4w9WgXcQ?start=30'][src*='autoplay=1'][src*='mute=1']" "css_element" should exist
