<?php

namespace App\Channels;

class NigeriabulksmsMessage
{
    public $content;
    public $from;
    public $recipients;

    public function setContent($content): self
    {
        $this->content = trim($content);

        return $this;
    }

    public function getContent()
    {
        return $this->content;
    }

    public function setFrom($from): self
    {
        $this->from = $from;

        return $this;
    }

    public function getFrom()
    {
        return $this->from;
    }

    public function setRecipients($recipients): self
    {
        $this->recipients = is_array($recipients) ? implode(',', $recipients) : $recipients;

        return $this;
    }

    public function getRecipients()
    {
        return $this->recipients;
    }
}
