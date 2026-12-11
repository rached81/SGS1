CREATE TABLE vince_calendrier (
  id int(11) NOT NULL auto_increment,
  date date NOT NULL default '0000-00-00',
  tache mediumtext NOT NULL,
  repeat tinyint(1) NOT NULL default '0',
  PRIMARY KEY  (id),
  KEY repeat (repeat)
) TYPE=MyISAM;