/** listings_box Plugin **/
UPDATE `{db_prefix}listing_box` SET `Count` = '12' WHERE `ID` = '1' LIMIT 1;
UPDATE `{db_prefix}blocks` SET `Content` = REPLACE(`Content`, '"6"', '"12"') WHERE `Key` = 'listing_box_1' LIMIT 1;
/** listings_box Plugin end **/
