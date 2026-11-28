def refund_s3(days, channel):
    return days > 30 and channel == 'web'
